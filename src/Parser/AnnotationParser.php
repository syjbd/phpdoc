<?php

namespace Dasher\WebmanDocs\Parser;

use ReflectionClass;
use ReflectionMethod;
use Dasher\WebmanDocs\Annotation as Api;

class AnnotationParser
{
    /**
     * Parse annotations from a controller class and its methods
     */
    public function parse(string $controllerClass): array
    {
        $reflection = new ReflectionClass($controllerClass);
        $groupAnnotation = $this->getClassAnnotation($reflection, Group::class);

        $endpoints = [];

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $endpointData = $this->parseMethodAnnotations($method, $groupAnnotation);
            if ($endpointData) {
                $endpoints[] = $endpointData;
            }
        }

        return [
            'group' => $groupAnnotation ? $this->parseGroupAnnotation($groupAnnotation) : null,
            'endpoints' => $endpoints,
        ];
    }

    /**
     * Parse method-level annotations
     */
    private function parseMethodAnnotations(ReflectionMethod $method, ?object $groupAnnotation): ?array
    {
        $endpointAnnotation = $this->getMethodAnnotation($method, Endpoint::class);

        if (!$endpointAnnotation) {
            return null;
        }

        // Collect all parameter annotations
        $queryParams = $this->getMethodAnnotations($method, QueryParam::class);
        $bodyParams = $this->getMethodAnnotations($method, BodyParam::class);
        $headers = $this->getMethodAnnotations($method, Header::class);
        $responses = $this->getMethodAnnotations($method, Response::class);
        $authAnnotation = $this->getMethodOrClassAnnotation($method, Auth::class, $groupAnnotation);

        return [
            'path' => $endpointAnnotation->path,
            'method' => $endpointAnnotation->method,
            'summary' => $endpointAnnotation->summary ?: $method->getName(),
            'description' => $endpointAnnotation->description,
            'tags' => !empty($endpointAnnotation->tags)
                ? $endpointAnnotation->tags
                : ($groupAnnotation ? [$groupAnnotation->name] : ['Default']),
            'deprecated' => $endpointAnnotation->deprecated,
            'operationId' => $endpointAnnotation->operationId ?: $method->getName(),
            'order' => $endpointAnnotation->order,
            'parameters' => [
                'query' => array_map(fn($q) => $q->toArray(), $queryParams),
                'body' => array_map(fn($b) => $b->toArray(), $bodyParams),
                'header' => array_map(fn($h) => $h->toArray(), $headers),
            ],
            'responses' => !empty($responses)
                ? array_map(fn($r) => $r->toArray(), $responses)
                : [['status' => 200, 'description' => 'Success']],
            'auth' => $authAnnotation ? $authAnnotation->toArray() : null,
            'controller' => get_class($method->getDeclaringClass()),
            'action' => $method->getName(),
        ];
    }

    /**
     * Get single annotation from class
     */
    private function getClassAnnotation(ReflectionClass $reflection, string $annotationClass): ?object
    {
        $attributes = $reflection->getAttributes($annotationClass);
        if (!empty($attributes)) {
            return $attributes[0]->newInstance();
        }

        // Fallback to docblock parsing for PHP < 8
        return $this->parseDocBlockAnnotation($reflection->getDocComment(), $annotationClass);
    }

    /**
     * Get single annotation from method
     */
    private function getMethodAnnotation(ReflectionMethod $method, string $annotationClass): ?object
    {
        $attributes = $method->getAttributes($annotationClass);
        if (!empty($attributes)) {
            return $attributes[0]->newInstance();
        }

        return $this->parseDocBlockAnnotation($method->getDocComment(), $annotationClass);
    }

    /**
     * Get multiple repeatable annotations from method
     */
    private function getMethodAnnotations(ReflectionMethod $method, string $annotationClass): array
    {
        $attributes = $method->getAttributes($annotationClass);
        if (!empty($attributes)) {
            return array_map(fn($attr) => $attr->newInstance(), $attributes);
        }

        return $this->parseDocBlockRepeatableAnnotations($method->getDocComment(), $annotationClass);
    }

    /**
     * Get annotation from method or fallback to class
     */
    private function getMethodOrClassAnnotation(
        ReflectionMethod $method,
        string $annotationClass,
        ?object $classAnnotation
    ): ?object {
        $methodAnnotation = $this->getMethodAnnotation($method, $annotationClass);
        return $methodAnnotation ?: $classAnnotation;
    }

    /**
     * Parse group annotation to array
     */
    private function parseGroupAnnotation(object $annotation): array
    {
        return [
            'name' => $annotation->name,
            'description' => $annotation->description,
            'tags' => $annotation->tags,
            'hidden' => $annotation->hidden,
        ];
    }

    /**
     * Parse docblock for single annotation (fallback for PHP < 8)
     */
    private function parseDocBlockAnnotation(?string $docComment, string $annotationClass): ?object
    {
        if (!$docComment) {
            return null;
        }

        $shortName = (new \ReflectionClass($annotationClass))->getShortName();
        $pattern = '/@Api\\\\' . preg_quote($shortName, '/') . '\((.*?)\)/s';

        if (!preg_match($pattern, $docComment, $matches)) {
            return null;
        }

        // Parse annotation parameters
        $params = $this->parseAnnotationParams($matches[1]);
        return new $annotationClass($params);
    }

    /**
     * Parse docblock for repeatable annotations
     */
    private function parseDocBlockRepeatableAnnotations(?string $docComment, string $annotationClass): array
    {
        if (!$docComment) {
            return [];
        }

        $shortName = (new \ReflectionClass($annotationClass))->getShortName();
        $pattern = '/@Api\\\\' . preg_quote($shortName, '/') . '\((.*?)\)/s';

        preg_match_all($pattern, $docComment, $matches, PREG_SET_ORDER);

        $results = [];
        foreach ($matches as $match) {
            $params = $this->parseAnnotationParams($match[1]);
            $results[] = new $annotationClass($params);
        }

        return $results;
    }

    /**
     * Parse annotation parameters from string
     */
    private function parseAnnotationParams(string $paramsString): array
    {
        $params = [];

        // Simple parser for key=value pairs
        // This is a simplified version - for production, use a proper parser
        preg_match_all('/(\w+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|(\[[^\]]*\])|([^,\s]+))/', $paramsString, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $key = $match[1];
            $value = $match[2] !== '' ? $match[2] :
                     ($match[3] !== '' ? $match[3] :
                     ($match[4] !== '' ? $this->parseArray($match[4]) :
                     $this->parseValue($match[5])));
            $params[$key] = $value;
        }

        return $params;
    }

    /**
     * Parse array string like {"key": "value"}
     */
    private function parseArray(string $arrayString): mixed
    {
        // Try to decode as JSON
        $decoded = json_decode($arrayString, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        return $arrayString;
    }

    /**
     * Parse scalar value
     */
    private function parseValue(string $value): mixed
    {
        if ($value === 'true') return true;
        if ($value === 'false') return false;
        if ($value === 'null') return null;
        if (is_numeric($value)) return $value + 0;

        return trim($value, '"\'');
    }
}
