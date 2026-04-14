#!/usr/bin/env php
<?php

/**
 * CLI tool to generate API documentation
 */

// Find autoloader
$possiblePaths = [
    __DIR__ . '/../vendor/autoload.php',
    __DIR__ . '/../../../vendor/autoload.php',
];

$autoloadPath = null;
foreach ($possiblePaths as $path) {
    if (file_exists($path)) {
        $autoloadPath = $path;
        break;
    }
}

if (!$autoloadPath) {
    fwrite(STDERR, "Error: Could not find autoload.php. Please run 'composer install' first.\n");
    exit(1);
}

require $autoloadPath;

use Webman\ApiDocs\Parser\RouteScanner;

// Parse command line arguments
$options = getopt('o:f:h', ['output:', 'format:', 'help']);

$help = isset($options['h']) || isset($options['help']);
$output = $options['o'] ?? $options['output'] ?? null;
$format = $options['f'] ?? $options['format'] ?? 'json';

if ($help) {
    echo "Usage: php bin/generate-docs.php [OPTIONS]\n\n";
    echo "Options:\n";
    echo "  -o, --output FILE   Output file path (default: stdout)\n";
    echo "  -f, --format FMT    Output format: json, yaml (default: json)\n";
    echo "  -h, --help          Show this help message\n";
    exit(0);
}

try {
    // Get controller directories from config
    $configFile = getcwd() . '/config/plugin/webman/api-docs/app.php';

    if (file_exists($configFile)) {
        $config = require $configFile;
        $controllerDirs = $config['controllers'] ?? [];
    } else {
        // Default controller directory
        $controllerDirs = [getcwd() . '/app/controller'];
    }

    $scanner = new RouteScanner($controllerDirs);
    $docs = $scanner->scan();

    // Generate output
    if ($format === 'yaml') {
        $output_content = arrayToYaml($docs);
        $contentType = 'application/x-yaml';
    } else {
        $output_content = json_encode($docs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $contentType = 'application/json';
    }

    // Output to file or stdout
    if ($output) {
        // Create directory if it doesn't exist
        $dir = dirname($output);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($output, $output_content);
        echo "Documentation generated successfully: {$output}\n";
        echo "Total endpoints: " . count($docs['endpoints']) . "\n";
        echo "Total groups: " . count($docs['groups']) . "\n";
    } else {
        echo $output_content;
    }
} catch (\Exception $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    if (isset($argv) && in_array('--debug', $argv)) {
        fwrite(STDERR, $e->getTraceAsString() . "\n");
    }
    exit(1);
}

/**
 * Simple array to YAML converter
 */
function arrayToYaml(array $data, int $indent = 0): string
{
    $yaml = '';
    $prefix = str_repeat('  ', $indent);

    foreach ($data as $key => $value) {
        if (is_array($value)) {
            if (isList($value)) {
                $yaml .= "{$prefix}{$key}:\n";
                foreach ($value as $item) {
                    if (is_array($item)) {
                        $yaml .= "{$prefix}- \n" . arrayToYaml($item, $indent + 1);
                    } else {
                        $yaml .= "{$prefix}- " . formatYamlValue($item) . "\n";
                    }
                }
            } else {
                $yaml .= "{$prefix}{$key}:\n" . arrayToYaml($value, $indent + 1);
            }
        } else {
            $yaml .= "{$prefix}{$key}: " . formatYamlValue($value) . "\n";
        }
    }

    return $yaml;
}

function isList(array $array): bool
{
    return array_keys($array) === range(0, count($array) - 1);
}

function formatYamlValue(mixed $value): string
{
    if (is_bool($value)) return $value ? 'true' : 'false';
    if (is_null($value)) return 'null';
    if (is_numeric($value)) return (string)$value;
    return "'" . addslashes((string)$value) . "'";
}
