<?php

namespace Dasher\WebmanDocs\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"METHOD"})
 */
#[Attribute(Attribute::TARGET_METHOD)]
class Endpoint
{
    public string $path;
    public string $method = 'GET';
    public string $summary = '';
    public string $description = '';
    public array $tags = [];
    public bool $deprecated = false;
    public ?string $operationId = null;
    public array $security = [];
    public int $order = 0;

    public function __construct(array|string $values = [])
    {
        if (is_string($values)) {
            $this->path = $values;
            return;
        }

        foreach ($values as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }

        // Normalize method to uppercase
        $this->method = strtoupper($this->method);
    }
}
