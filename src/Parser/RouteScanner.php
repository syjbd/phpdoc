<?php

namespace Dasher\WebmanDocs\Parser;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;

class RouteScanner
{
    private array $controllerDirs;
    private AnnotationParser $annotationParser;

    public function __construct(array $controllerDirs = [])
    {
        $this->controllerDirs = $controllerDirs ?: [base_path() . '/app/controller'];
        $this->annotationParser = new AnnotationParser();
    }

    /**
     * Scan all controllers and extract API documentation
     */
    public function scan(): array
    {
        $controllers = $this->findControllers();
        $allEndpoints = [];
        $groups = [];

        foreach ($controllers as $controllerClass) {
            try {
                $data = $this->annotationParser->parse($controllerClass);

                if (!empty($data['endpoints'])) {
                    // Add group info to endpoints
                    if ($data['group']) {
                        $groupName = $data['group']['name'];
                        if (!isset($groups[$groupName])) {
                            $groups[$groupName] = $data['group'];
                        }

                        foreach ($data['endpoints'] as &$endpoint) {
                            if (empty($endpoint['tags'])) {
                                $endpoint['tags'] = [$groupName];
                            }
                        }
                    }

                    $allEndpoints = array_merge($allEndpoints, $data['endpoints']);
                }
            } catch (\Exception $e) {
                // Skip controllers that can't be parsed
                error_log("Failed to parse controller {$controllerClass}: " . $e->getMessage());
            }
        }

        // Sort endpoints by order and path
        usort($allEndpoints, function ($a, $b) {
            if ($a['order'] !== $b['order']) {
                return $a['order'] <=> $b['order'];
            }
            return strcmp($a['path'], $b['path']);
        });

        return [
            'groups' => array_values($groups),
            'endpoints' => $allEndpoints,
            'info' => [
                'title' => config('plugin.dasher.webman-docs.app.title', 'API Documentation'),
                'description' => config('plugin.dasher.webman-docs.app.description', ''),
                'version' => config('plugin.dasher.webman-docs.app.version', '1.0.0'),
            ],
            'servers' => config('plugin.dasher.webman-docs.app.servers', []),
            'auth' => config('plugin.dasher.webman-docs.app.auth', null),
        ];
    }

    /**
     * Find all controller classes in configured directories
     */
    private function findControllers(): array
    {
        $controllers = [];

        foreach ($this->controllerDirs as $dir) {
            if (!is_dir($dir)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if ($file->getExtension() === 'php') {
                    $className = $this->fileToClass($file->getPathname(), $dir);
                    if ($className && class_exists($className)) {
                        $controllers[] = $className;
                    }
                }
            }
        }

        return array_unique($controllers);
    }

    /**
     * Convert file path to fully qualified class name
     */
    private function fileToClass(string $filePath, string $baseDir): ?string
    {
        $relativePath = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $filePath);
        $relativePath = str_replace('.php', '', $relativePath);

        // Convert directory separators to namespace separators
        $className = str_replace(DIRECTORY_SEPARATOR, '\\', $relativePath);

        // Get namespace from composer autoload or assume app namespace
        $namespace = 'app';
        if (strpos($className, 'app\\') === 0) {
            $className = substr($className, 4);
        }

        return $namespace . '\\' . $className;
    }

    /**
     * Scan specific controller
     */
    public function scanController(string $controllerClass): array
    {
        if (!class_exists($controllerClass)) {
            throw new \InvalidArgumentException("Controller class {$controllerClass} does not exist");
        }

        return $this->annotationParser->parse($controllerClass);
    }
}
