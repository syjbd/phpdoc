<?php

namespace App\Controller;

use support\Request;
use Dasher\WebmanDocs\Annotation as Api;

/**
 * @Api\Group(
 *     name="商品管理",
 *     description="商品相关的 API 接口，包括商品的增删改查、分类管理等功能"
 * )
 */
#[Api\Group(name: '商品管理', description: '商品相关的 API 接口，包括商品的增删改查、分类管理等功能')]
class ProductController
{
    /**
     * @Api\Endpoint(
     *     path="/api/products",
     *     method="GET",
     *     summary="获取商品列表",
     *     description="分页获取商品列表，支持多种筛选和排序选项",
     *     order=1
     * )
     * @Api\QueryParam(name="page", type="integer", example=1, description="页码")
     * @Api\QueryParam(name="limit", type="integer", example=20, description="每页数量")
     * @Api\QueryParam(name="category_id", type="integer", example=1, description="分类ID")
     * @Api\QueryParam(name="keyword", type="string", example="手机", description="搜索关键词")
     * @Api\QueryParam(name="min_price", type="number", example=100, description="最低价格")
     * @Api\QueryParam(name="max_price", type="number", example=1000, description="最高价格")
     * @Api\QueryParam(name="sort", type="string", example="created_at", description="排序字段", enum=["created_at", "price", "sales"])
     * @Api\QueryParam(name="order", type="string", example="desc", description="排序方向", enum=["asc", "desc"])
     * @Api\Response(status=200, description="成功", schema={
     *     "code": 200,
     *     "message": "success",
     *     "data": {
     *         "list": [
     *             {
     *                 "id": 1,
     *                 "name": "iPhone 15 Pro",
     *                 "price": 7999,
     *                 "stock": 100,
     *                 "category_id": 1,
     *                 "image": "https://example.com/product.jpg",
     *                 "created_at": "2024-01-01 00:00:00"
     *             }
     *         ],
     *         "total": 100,
     *         "page": 1,
     *         "limit": 20
     *     }
     * })
     */
    #[Api\Endpoint(
        path: '/api/products',
        method: 'GET',
        summary: '获取商品列表',
        description: '分页获取商品列表，支持多种筛选和排序选项',
        order: 1
    )]
    #[Api\QueryParam(name: 'page', type: 'integer', example: 1, description: '页码')]
    #[Api\QueryParam(name: 'limit', type: 'integer', example: 20, description: '每页数量')]
    #[Api\QueryParam(name: 'category_id', type: 'integer', example: 1, description: '分类ID')]
    #[Api\QueryParam(name: 'keyword', type: 'string', example: '手机', description: '搜索关键词')]
    #[Api\QueryParam(name: 'min_price', type: 'number', example: 100, description: '最低价格')]
    #[Api\QueryParam(name: 'max_price', type: 'number', example: 1000, description: '最高价格')]
    #[Api\QueryParam(name: 'sort', type: 'string', example: 'created_at', description: '排序字段', enum: ['created_at', 'price', 'sales'])]
    #[Api\QueryParam(name: 'order', type: 'string', example: 'desc', description: '排序方向', enum: ['asc', 'desc'])]
    #[Api\Response(status: 200, description: '成功', schema: [
        'code' => 200,
        'message' => 'success',
        'data' => [
            'list' => [
                [
                    'id' => 1,
                    'name' => 'iPhone 15 Pro',
                    'price' => 7999,
                    'stock' => 100,
                    'category_id' => 1,
                    'image' => 'https://example.com/product.jpg',
                    'created_at' => '2024-01-01 00:00:00'
                ]
            ],
            'total' => 100,
            'page' => 1,
            'limit' => 20
        ]
    ])]
    public function index(Request $request)
    {
        return json([
            'code' => 200,
            'message' => 'success',
            'data' => [
                'list' => [],
                'total' => 0,
                'page' => 1,
                'limit' => 20,
            ],
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/products",
     *     method="POST",
     *     summary="创建商品",
     *     description="添加新商品到系统中",
     *     order=2
     * )
     * @Api\BodyParam(name="name", type="string", required=true, example="iPhone 15 Pro", description="商品名称")
     * @Api\BodyParam(name="description", type="string", example="最新款 iPhone", description="商品描述")
     * @Api\BodyParam(name="price", type="number", required=true, example=7999, description="商品价格", min=0)
     * @Api\BodyParam(name="stock", type="integer", example=100, description="库存数量", min=0)
     * @Api\BodyParam(name="category_id", type="integer", required=true, example=1, description="分类ID")
     * @Api\BodyParam(name="images", type="array", example=["https://example.com/1.jpg"], description="商品图片URL列表")
     * @Api\BodyParam(name="specs", type="object", example={"color": "黑色", "storage": "256GB"}, description="商品规格")
     * @Api\Response(status=201, description="创建成功", schema={
     *     "code": 201,
     *     "message": "创建成功",
     *     "data": {"id": 1}
     * })
     * @Api\Response(status=422, description="验证失败")
     */
    #[Api\Endpoint(
        path: '/api/products',
        method: 'POST',
        summary: '创建商品',
        description: '添加新商品到系统中',
        order: 2
    )]
    #[Api\BodyParam(name: 'name', type: 'string', required: true, example: 'iPhone 15 Pro', description: '商品名称')]
    #[Api\BodyParam(name: 'description', type: 'string', example: '最新款 iPhone', description: '商品描述')]
    #[Api\BodyParam(name: 'price', type: 'number', required: true, example: 7999, description: '商品价格', min: 0)]
    #[Api\BodyParam(name: 'stock', type: 'integer', example: 100, description: '库存数量', min: 0)]
    #[Api\BodyParam(name: 'category_id', type: 'integer', required: true, example: 1, description: '分类ID')]
    #[Api\BodyParam(name: 'images', type: 'array', example: ['https://example.com/1.jpg'], description: '商品图片URL列表')]
    #[Api\BodyParam(name: 'specs', type: 'object', example: ['color' => '黑色', 'storage' => '256GB'], description: '商品规格')]
    #[Api\Response(status: 201, description: '创建成功', schema: [
        'code' => 201,
        'message' => '创建成功',
        'data' => ['id' => 1]
    ])]
    #[Api\Response(status: 422, description: '验证失败')]
    public function store(Request $request)
    {
        return json([
            'code' => 201,
            'message' => '创建成功',
            'data' => ['id' => 1],
        ], 201);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/products/{id}",
     *     method="GET",
     *     summary="获取商品详情",
     *     description="根据商品ID获取详细信息，包括规格、库存等",
     *     order=3
     * )
     * @Api\Response(status=200, description="成功", schema={
     *     "code": 200,
     *     "data": {
     *         "id": 1,
     *         "name": "iPhone 15 Pro",
     *         "description": "最新款 iPhone",
     *         "price": 7999,
     *         "stock": 100,
     *         "category_id": 1,
     *         "category_name": "手机",
     *         "images": ["https://example.com/1.jpg"],
     *         "specs": {"color": "黑色", "storage": "256GB"},
     *         "sales": 1000,
     *         "created_at": "2024-01-01 00:00:00",
     *         "updated_at": "2024-01-01 00:00:00"
     *     }
     * })
     * @Api\Response(status=404, description="商品不存在")
     */
    #[Api\Endpoint(
        path: '/api/products/{id}',
        method: 'GET',
        summary: '获取商品详情',
        description: '根据商品ID获取详细信息，包括规格、库存等',
        order: 3
    )]
    #[Api\Response(status: 200, description: '成功', schema: [
        'code' => 200,
        'data' => [
            'id' => 1,
            'name' => 'iPhone 15 Pro',
            'description' => '最新款 iPhone',
            'price' => 7999,
            'stock' => 100,
            'category_id' => 1,
            'category_name' => '手机',
            'images' => ['https://example.com/1.jpg'],
            'specs' => ['color' => '黑色', 'storage' => '256GB'],
            'sales' => 1000,
            'created_at' => '2024-01-01 00:00:00',
            'updated_at' => '2024-01-01 00:00:00'
        ]
    ])]
    #[Api\Response(status: 404, description: '商品不存在')]
    public function show(Request $request, int $id)
    {
        return json([
            'code' => 200,
            'data' => [
                'id' => $id,
                'name' => 'iPhone 15 Pro',
                'price' => 7999,
            ],
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/products/{id}",
     *     method="PUT",
     *     summary="更新商品",
     *     description="更新商品信息，支持部分更新",
     *     order=4
     * )
     * @Api\BodyParam(name="name", type="string", example="iPhone 15 Pro Max", description="商品名称")
     * @Api\BodyParam(name="price", type="number", example=8999, description="商品价格")
     * @Api\BodyParam(name="stock", type="integer", example=50, description="库存数量")
     * @Api\Response(status=200, description="更新成功")
     * @Api\Response(status=404, description="商品不存在")
     */
    #[Api\Endpoint(
        path: '/api/products/{id}',
        method: 'PUT',
        summary: '更新商品',
        description: '更新商品信息，支持部分更新',
        order: 4
    )]
    #[Api\BodyParam(name: 'name', type: 'string', example: 'iPhone 15 Pro Max', description: '商品名称')]
    #[Api\BodyParam(name: 'price', type: 'number', example: 8999, description: '商品价格')]
    #[Api\BodyParam(name: 'stock', type: 'integer', example: 50, description: '库存数量')]
    #[Api\Response(status: 200, description: '更新成功')]
    #[Api\Response(status: 404, description: '商品不存在')]
    public function update(Request $request, int $id)
    {
        return json([
            'code' => 200,
            'message' => '更新成功',
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/products/{id}",
     *     method="DELETE",
     *     summary="删除商品",
     *     description="从系统中删除商品（软删除）",
     *     order=5
     * )
     * @Api\Response(status=200, description="删除成功")
     * @Api\Response(status=404, description="商品不存在")
     */
    #[Api\Endpoint(
        path: '/api/products/{id}',
        method: 'DELETE',
        summary: '删除商品',
        description: '从系统中删除商品（软删除）',
        order: 5
    )]
    #[Api\Response(status: 200, description: '删除成功')]
    #[Api\Response(status: 404, description: '商品不存在')]
    public function destroy(Request $request, int $id)
    {
        return json([
            'code' => 200,
            'message' => '删除成功',
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/products/{id}/stock",
     *     method="PATCH",
     *     summary="更新库存",
     *     description="快速更新商品库存数量",
     *     order=6
     * )
     * @Api\BodyParam(name="stock", type="integer", required=true, example=100, description="新的库存数量")
     * @Api\BodyParam(name="operation", type="string", example="set", description="操作类型", enum=["set", "add", "subtract"])
     * @Api\Response(status=200, description="更新成功", schema={
     *     "code": 200,
     *     "message": "库存更新成功",
     *     "data": {"stock": 100}
     * })
     */
    #[Api\Endpoint(
        path: '/api/products/{id}/stock',
        method: 'PATCH',
        summary: '更新库存',
        description: '快速更新商品库存数量',
        order: 6
    )]
    #[Api\BodyParam(name: 'stock', type: 'integer', required: true, example: 100, description: '新的库存数量')]
    #[Api\BodyParam(name: 'operation', type: 'string', example: 'set', description: '操作类型', enum: ['set', 'add', 'subtract'])]
    #[Api\Response(status: 200, description: '更新成功', schema: [
        'code' => 200,
        'message' => '库存更新成功',
        'data' => ['stock' => 100]
    ])]
    public function updateStock(Request $request, int $id)
    {
        return json([
            'code' => 200,
            'message' => '库存更新成功',
            'data' => ['stock' => 100],
        ]);
    }
}
