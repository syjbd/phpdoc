<?php

namespace Dasher\WebmanDocs\Tests;

use PHPUnit\Framework\TestCase;
use Dasher\WebmanDocs\Annotation as Api;
use Dasher\WebmanDocs\Parser\AnnotationParser;

class AnnotationTest extends TestCase
{
    /**
     * Test Group annotation
     */
    public function testGroupAnnotation()
    {
        $group = new Api\Group([
            'name' => 'Test Group',
            'description' => 'Test Description',
        ]);

        $this->assertEquals('Test Group', $group->name);
        $this->assertEquals('Test Description', $group->description);
        $this->assertFalse($group->hidden);
    }

    /**
     * Test Endpoint annotation
     */
    public function testEndpointAnnotation()
    {
        $endpoint = new Api\Endpoint([
            'path' => '/api/test',
            'method' => 'POST',
            'summary' => 'Test Endpoint',
            'description' => 'Test Description',
        ]);

        $this->assertEquals('/api/test', $endpoint->path);
        $this->assertEquals('POST', $endpoint->method);
        $this->assertEquals('Test Endpoint', $endpoint->summary);
    }

    /**
     * Test QueryParam annotation
     */
    public function testQueryParamAnnotation()
    {
        $param = new Api\QueryParam([
            'name' => 'page',
            'type' => 'integer',
            'required' => false,
            'example' => 1,
            'description' => 'Page number',
        ]);

        $array = $param->toArray();

        $this->assertEquals('page', $array['name']);
        $this->assertEquals('query', $array['in']);
        $this->assertEquals('integer', $array['type']);
        $this->assertFalse($array['required']);
        $this->assertEquals(1, $array['example']);
    }

    /**
     * Test BodyParam annotation
     */
    public function testBodyParamAnnotation()
    {
        $param = new Api\BodyParam([
            'name' => 'email',
            'type' => 'string',
            'required' => true,
            'example' => 'test@example.com',
            'format' => 'email',
        ]);

        $array = $param->toArray();

        $this->assertEquals('email', $array['name']);
        $this->assertEquals('body', $array['in']);
        $this->assertTrue($array['required']);
        $this->assertEquals('email', $array['format']);
    }

    /**
     * Test Response annotation
     */
    public function testResponseAnnotation()
    {
        $response = new Api\Response([
            'status' => 200,
            'description' => 'Success',
            'schema' => ['code' => 200, 'data' => []],
        ]);

        $array = $response->toArray();

        $this->assertEquals(200, $array['status']);
        $this->assertEquals('Success', $array['description']);
        $this->assertArrayHasKey('code', $array['schema']);
    }

    /**
     * Test Auth annotation
     */
    public function testAuthAnnotation()
    {
        $auth = new Api\Auth([
            'type' => 'bearer',
            'scheme' => 'Bearer',
            'bearerFormat' => 'JWT',
        ]);

        $array = $auth->toArray();

        $this->assertEquals('bearer', $array['type']);
        $this->assertEquals('Bearer', $array['scheme']);
        $this->assertEquals('JWT', $array['bearerFormat']);
    }

    /**
     * Test AnnotationParser with mock controller
     */
    public function testAnnotationParser()
    {
        $parser = new AnnotationParser();

        // Create a mock controller class for testing
        $mockController = new class {
            #[Api\Group(name: 'Test', description: 'Test Group')]
            #[Api\Endpoint(path: '/api/test', method: 'GET', summary: 'Test')]
            #[Api\QueryParam(name: 'id', type: 'integer', example: 1)]
            #[Api\Response(status: 200, description: 'Success')]
            public function testMethod()
            {
                return [];
            }
        };

        $result = $parser->parse(get_class($mockController));

        $this->assertArrayHasKey('group', $result);
        $this->assertArrayHasKey('endpoints', $result);
        $this->assertCount(1, $result['endpoints']);
    }

    /**
     * Test Header annotation
     */
    public function testHeaderAnnotation()
    {
        $header = new Api\Header([
            'name' => 'Authorization',
            'type' => 'string',
            'required' => true,
            'example' => 'Bearer token',
        ]);

        $array = $header->toArray();

        $this->assertEquals('Authorization', $array['name']);
        $this->assertEquals('header', $array['in']);
        $this->assertTrue($array['required']);
    }

    /**
     * Test annotation with default values
     */
    public function testDefaultValues()
    {
        $endpoint = new Api\Endpoint('/api/test');

        $this->assertEquals('/api/test', $endpoint->path);
        $this->assertEquals('GET', $endpoint->method);
        $this->assertFalse($endpoint->deprecated);
    }

    /**
     * Test query param with enum values
     */
    public function testQueryParamWithEnum()
    {
        $param = new Api\QueryParam([
            'name' => 'status',
            'type' => 'string',
            'enum' => ['active', 'inactive', 'pending'],
        ]);

        $array = $param->toArray();

        $this->assertEquals(['active', 'inactive', 'pending'], $array['enum']);
    }
}
