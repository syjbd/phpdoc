<?php

namespace Dasher\WebmanDocs\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"METHOD"})
 */
#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Header
{
    public string $name;
    public string $type = 'string';
    public bool $required = false;
    public mixed $example = null;
    public string $description = '';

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
            'in' => 'header',
            'type' => $this->type,
            'required' => $this->required,
            'description' => $this->description,
        ];

        if ($this->example !== null) {
            $result['example'] = $this->example;
        }

        return $result;
    }
}
