<?php

namespace Dasher\WebmanDocs\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"METHOD"})
 */
#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class BodyParam
{
    public string $name;
    public string $type = 'string';
    public bool $required = false;
    public mixed $default = null;
    public mixed $example = null;
    public string $description = '';
    public array $enum = [];
    public ?array $schema = null;
    public ?int $min = null;
    public ?int $max = null;
    public ?int $minLength = null;
    public ?int $maxLength = null;
    public ?string $pattern = null;
    public string $format = '';

    public function __construct(array|string $values = [])
    {
        if (is_string($values)) {
            $this->name = $values;
            return;
        }

        foreach ($values as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function toArray(): array
    {
        $result = [
            'name' => $this->name,
            'in' => 'body',
            'type' => $this->type,
            'required' => $this->required,
            'description' => $this->description,
        ];

        if ($this->example !== null) {
            $result['example'] = $this->example;
        }

        if ($this->default !== null) {
            $result['default'] = $this->default;
        }

        if (!empty($this->enum)) {
            $result['enum'] = $this->enum;
        }

        if (!empty($this->format)) {
            $result['format'] = $this->format;
        }

        return $result;
    }
}
