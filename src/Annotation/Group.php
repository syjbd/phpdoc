<?php

namespace Dasher\WebmanDocs\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"CLASS"})
 */
#[Attribute(Attribute::TARGET_CLASS)]
class Group
{
    public string $name;
    public string $description = '';
    public array $tags = [];
    public bool $hidden = false;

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
}
