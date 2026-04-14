<?php

namespace Dasher\WebmanDocs\Controller;

use support\Request;
use support\Response;
use Dasher\WebmanDocs\Parser\RouteScanner;

class ApiDocsController
{
    /**
     * Display the API documentation UI
     */
    public function index(Request $request): Response
    {
        $htmlFile = __DIR__ . '/../../public/api-docs/index.html';

        if (!file_exists($htmlFile)) {
            return json(['error' => 'Documentation UI not found']);
        }

        $html = file_get_contents($htmlFile);

        return response($html, 200, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    /**
     * Return API documentation as JSON
     */
    public function json(Request $request): Response
    {
        try {
            $config = config('plugin.dasher.webman-docs.app', []);
            $controllerDirs = $config['controllers'] ?? [];

            $scanner = new RouteScanner($controllerDirs);
            $docs = $scanner->scan();

            return json([
                'success' => true,
                'data' => $docs,
            ]);
        } catch (\Exception $e) {
            return json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null,
            ], 500);
        }
    }

    /**
     * Export documentation as OpenAPI/Swagger format
     */
    public function export(Request $request): Response
    {
        try {
            $config = config('plugin.dasher.webman-docs.app', []);
            $controllerDirs = $config['controllers'] ?? [];

            $scanner = new RouteScanner($controllerDirs);
            $docs = $scanner->scan();

            // Convert to OpenAPI format
            $openapi = $this->convertToOpenApi($docs);

            $format = $request->get('format', 'json');

            if ($format === 'yaml') {
                // Simple YAML conversion (in production, use a proper YAML library)
                $yaml = $this->arrayToYaml($openapi);
                return response($yaml, 200, ['Content-Type' => 'application/x-yaml']);
            }

            return json($openapi, 200, [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="openapi.json"',
            ]);
        } catch (\Exception $e) {
            return json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Convert internal format to OpenAPI 3.0
     */
    private function convertToOpenApi(array $docs): array
    {
        $openapi = [
            'openapi' => '3.0.0',
            'info' => [
                'title' => $docs['info']['title'] ?? 'API Documentation',
                'description' => $docs['info']['description'] ?? '',
                'version' => $docs['info']['version'] ?? '1.0.0',
            ],
            'servers' => $docs['servers'] ?? [],
            'paths' => [],
            'components' => [
                'securitySchemes' => [],
            ],
        ];

        // Add security schemes
        if ($docs['auth']) {
            $openapi['components']['securitySchemes']['bearerAuth'] = [
                'type' => 'http',
                'scheme' => 'bearer',
                'bearerFormat' => 'JWT',
            ];
        }

        // Group endpoints by path
        foreach ($docs['endpoints'] as $endpoint) {
            $path = $endpoint['path'];
            $method = strtolower($endpoint['method']);

            if (!isset($openapi['paths'][$path])) {
                $openapi['paths'][$path] = [];
            }

            $operation = [
                'summary' => $endpoint['summary'] ?? '',
                'description' => $endpoint['description'] ?? '',
                'tags' => $endpoint['tags'] ?? [],
                'operationId' => $endpoint['operationId'] ?? null,
                'deprecated' => $endpoint['deprecated'] ?? false,
                'parameters' => [],
                'responses' => [],
            ];

            // Add query parameters
            if (!empty($endpoint['parameters']['query'])) {
                foreach ($endpoint['parameters']['query'] as $param) {
                    $operation['parameters'][] = [
                        'name' => $param['name'],
                        'in' => 'query',
                        'required' => $param['required'] ?? false,
                        'schema' => [
                            'type' => $param['type'] ?? 'string',
                        ],
                        'description' => $param['description'] ?? '',
                        'example' => $param['example'] ?? null,
                    ];
                }
            }

            // Add header parameters
            if (!empty($endpoint['parameters']['header'])) {
                foreach ($endpoint['parameters']['header'] as $param) {
                    $operation['parameters'][] = [
                        'name' => $param['name'],
                        'in' => 'header',
                        'required' => $param['required'] ?? false,
                        'schema' => [
                            'type' => $param['type'] ?? 'string',
                        ],
                        'description' => $param['description'] ?? '',
                    ];
                }
            }

            // Add request body
            if (!empty($endpoint['parameters']['body'])) {
                $requiredParams = [];
                $properties = [];

                foreach ($endpoint['parameters']['body'] as $param) {
                    if ($param['required'] ?? false) {
                        $requiredParams[] = $param['name'];
                    }

                    $properties[$param['name']] = [
                        'type' => $param['type'] ?? 'string',
                        'description' => $param['description'] ?? '',
                    ];

                    if (isset($param['example'])) {
                        $properties[$param['name']]['example'] = $param['example'];
                    }
                }

                $operation['requestBody'] = [
                    'required' => !empty($requiredParams),
                    'content' => [
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => $properties,
                                'required' => $requiredParams,
                            ],
                        ],
                    ],
                ];
            }

            // Add responses
            foreach ($endpoint['responses'] as $response) {
                $statusCode = (string)$response['status'];
                $operation['responses'][$statusCode] = [
                    'description' => $response['description'] ?? 'Success',
                ];

                if (isset($response['schema'])) {
                    $operation['responses'][$statusCode]['content'] = [
                        'application/json' => [
                            'schema' => $this->convertSchema($response['schema']),
                        ],
                    ];
                }
            }

            // Add security if required
            if ($endpoint['auth'] ?? null) {
                $operation['security'] = [['bearerAuth' => []]];
            }

            $openapi['paths'][$path][$method] = $operation;
        }

        return $openapi;
    }

    /**
     * Convert schema to OpenAPI format
     */
    private function convertSchema(mixed $schema): array
    {
        if (is_array($schema)) {
            // Check if it's already in OpenAPI format
            if (isset($schema['type'])) {
                return $schema;
            }

            // Convert simple object schema
            $properties = [];
            $required = [];

            foreach ($schema as $key => $value) {
                $properties[$key] = [
                    'type' => $this->getTypeFromValue($value),
                ];

                if (is_array($value)) {
                    $properties[$key]['properties'] = $this->convertSchema($value);
                } else {
                    $properties[$key]['example'] = $value;
                }
            }

            return [
                'type' => 'object',
                'properties' => $properties,
            ];
        }

        return ['type' => 'string'];
    }

    /**
     * Get type from value
     */
    private function getTypeFromValue(mixed $value): string
    {
        if (is_int($value)) return 'integer';
        if (is_float($value)) return 'number';
        if (is_bool($value)) return 'boolean';
        if (is_array($value)) return 'object';
        return 'string';
    }

    /**
     * Simple array to YAML converter
     */
    private function arrayToYaml(array $data, int $indent = 0): string
    {
        $yaml = '';
        $prefix = str_repeat('  ', $indent);

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                if ($this->isList($value)) {
                    $yaml .= "{$prefix}{$key}:\n";
                    foreach ($value as $item) {
                        if (is_array($item)) {
                            $yaml .= "{$prefix}- \n" . $this->arrayToYaml($item, $indent + 1);
                        } else {
                            $yaml .= "{$prefix}- {$this->formatYamlValue($item)}\n";
                        }
                    }
                } else {
                    $yaml .= "{$prefix}{$key}:\n" . $this->arrayToYaml($value, $indent + 1);
                }
            } else {
                $yaml .= "{$prefix}{$key}: {$this->formatYamlValue($value)}\n";
            }
        }

        return $yaml;
    }

    /**
     * Check if array is a list (sequential numeric keys)
     */
    private function isList(array $array): bool
    {
        return array_keys($array) === range(0, count($array) - 1);
    }

    /**
     * Format value for YAML
     */
    private function formatYamlValue(mixed $value): string
    {
        if (is_bool($value)) return $value ? 'true' : 'false';
        if (is_null($value)) return 'null';
        if (is_numeric($value)) return (string)$value;
        return "'" . addslashes((string)$value) . "'";
    }
}
