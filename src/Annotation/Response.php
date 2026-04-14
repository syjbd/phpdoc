<?php

namespace Dasher\WebmanDocs\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"METHOD"})
 */
#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Response
{
    public int $status = 200;
    public string $description = 'Success';
    public mixed $schema = null;
    public array $headers = [];
    public array $examples = [];

    public function __construct(array|string $values = [])
    {
        if (is_string($values)) {
            $this->description = $values;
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
            'status' => $this->status,
            'description' => $this->description,
        ];

        if ($this->schema !== null) {
            $result['schema'] = $this->schema;
        }

        if (!empty($this->examples)) {
            $result['examples'] = $this->examples;
        }

        return $result;
    }
}
