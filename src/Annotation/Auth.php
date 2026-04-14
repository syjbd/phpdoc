<?php

namespace Dasher\WebmanDocs\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"CLASS", "METHOD"})
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class Auth
{
    public string $type = 'bearer'; // bearer, api_key, basic, oauth2
    public string $scheme = 'Bearer';
    public string $bearerFormat = 'JWT';
    public string $name = 'Authorization';
    public string $in = 'header'; // header, query, cookie
    public array $scopes = [];
    public bool $required = true;

    public function __construct(array|string $values = [])
    {
        if (is_string($values)) {
            $this->type = $values;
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
            'type' => $this->type,
            'required' => $this->required,
        ];

        if ($this->type === 'bearer') {
            $result['scheme'] = $this->scheme;
            $result['bearerFormat'] = $this->bearerFormat;
        } elseif ($this->type === 'api_key') {
            $result['name'] = $this->name;
            $result['in'] = $this->in;
        }

        if (!empty($this->scopes)) {
            $result['scopes'] = $this->scopes;
        }

        return $result;
    }
}
