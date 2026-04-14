<?php

namespace App\Controller;

use support\Request;
use Dasher\WebmanDocs\Annotation as Api;

/**
 * @Api\Group(
 *     name="用户管理",
 *     description="用户相关的 API 接口，包括注册、登录、信息查询等功能"
 * )
 * @Api\Auth(type="bearer")
 */
#[Api\Group(name: '用户管理', description: '用户相关的 API 接口，包括注册、登录、信息查询等功能')]
#[Api\Auth(type: 'bearer')]
class UserController
{
    /**
     * @Api\Endpoint(
     *     path="/api/users",
     *     method="GET",
     *     summary="获取用户列表",
     *     description="分页获取所有用户信息，支持按名称搜索",
     *     order=1
     * )
     * @Api\QueryParam(name="page", type="integer", example=1, description="页码，从1开始")
     * @Api\QueryParam(name="limit", type="integer", example=10, description="每页数量，最大100")
     * @Api\QueryParam(name="keyword", type="string", example="张三", description="搜索关键词")
     * @Api\Response(status=200, description="成功", schema={
     *     "code": 200,
     *     "message": "success",
     *     "data": {
     *         "list": [
     *             {"id": 1, "name": "张三", "email": "zhangsan@example.com", "created_at": "2024-01-01 00:00:00"}
     *         ],
     *         "total": 100,
     *         "page": 1,
     *         "limit": 10
     *     }
     * })
     */
    #[Api\Endpoint(
        path: '/api/users',
        method: 'GET',
        summary: '获取用户列表',
        description: '分页获取所有用户信息，支持按名称搜索',
        order: 1
    )]
    #[Api\QueryParam(name: 'page', type: 'integer', example: 1, description: '页码，从1开始')]
    #[Api\QueryParam(name: 'limit', type: 'integer', example: 10, description: '每页数量，最大100')]
    #[Api\QueryParam(name: 'keyword', type: 'string', example: '张三', description: '搜索关键词')]
    #[Api\Response(status: 200, description: '成功', schema: [
        'code' => 200,
        'message' => 'success',
        'data' => [
            'list' => [
                ['id' => 1, 'name' => '张三', 'email' => 'zhangsan@example.com', 'created_at' => '2024-01-01 00:00:00']
            ],
            'total' => 100,
            'page' => 1,
            'limit' => 10
        ]
    ])]
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $keyword = $request->get('keyword', '');

        // Your implementation here
        return json([
            'code' => 200,
            'message' => 'success',
            'data' => [
                'list' => [],
                'total' => 0,
                'page' => $page,
                'limit' => $limit,
            ],
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/users",
     *     method="POST",
     *     summary="创建用户",
     *     description="注册新用户，需要提供用户名、邮箱和密码",
     *     order=2
     * )
     * @Api\BodyParam(name="name", type="string", required=true, example="张三", description="用户姓名")
     * @Api\BodyParam(name="email", type="string", required=true, example="zhangsan@example.com", description="邮箱地址", format="email")
     * @Api\BodyParam(name="password", type="string", required=true, example="******", description="密码，至少8位", minLength=8)
     * @Api\BodyParam(name="phone", type="string", example="13800138000", description="手机号码")
     * @Api\Response(status=201, description="创建成功", schema={
     *     "code": 201,
     *     "message": "创建成功",
     *     "data": {"id": 1, "name": "张三"}
     * })
     * @Api\Response(status=422, description="验证失败", schema={
     *     "code": 422,
     *     "message": "验证失败",
     *     "errors": {"email": ["该邮箱已被注册"]}
     * })
     */
    #[Api\Endpoint(
        path: '/api/users',
        method: 'POST',
        summary: '创建用户',
        description: '注册新用户，需要提供用户名、邮箱和密码',
        order: 2
    )]
    #[Api\BodyParam(name: 'name', type: 'string', required: true, example: '张三', description: '用户姓名')]
    #[Api\BodyParam(name: 'email', type: 'string', required: true, example: 'zhangsan@example.com', description: '邮箱地址', format: 'email')]
    #[Api\BodyParam(name: 'password', type: 'string', required: true, example: '******', description: '密码，至少8位', minLength: 8)]
    #[Api\BodyParam(name: 'phone', type: 'string', example: '13800138000', description: '手机号码')]
    #[Api\Response(status: 201, description: '创建成功', schema: [
        'code' => 201,
        'message' => '创建成功',
        'data' => ['id' => 1, 'name' => '张三']
    ])]
    #[Api\Response(status: 422, description: '验证失败', schema: [
        'code' => 422,
        'message' => '验证失败',
        'errors' => ['email' => ['该邮箱已被注册']]
    ])]
    public function store(Request $request)
    {
        $name = $request->post('name');
        $email = $request->post('email');
        $password = $request->post('password');

        // Your implementation here
        return json([
            'code' => 201,
            'message' => '创建成功',
            'data' => ['id' => 1, 'name' => $name],
        ], 201);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/users/{id}",
     *     method="GET",
     *     summary="获取用户详情",
     *     description="根据用户ID获取详细信息",
     *     order=3
     * )
     * @Api\Header(name="Authorization", type="string", required=true, example="Bearer token", description="认证令牌")
     * @Api\Response(status=200, description="成功", schema={
     *     "code": 200,
     *     "data": {
     *         "id": 1,
     *         "name": "张三",
     *         "email": "zhangsan@example.com",
     *         "phone": "13800138000",
     *         "avatar": "https://example.com/avatar.jpg",
     *         "created_at": "2024-01-01 00:00:00",
     *         "updated_at": "2024-01-01 00:00:00"
     *     }
     * })
     * @Api\Response(status=404, description="用户不存在", schema={
     *     "code": 404,
     *     "message": "用户不存在"
     * })
     */
    #[Api\Endpoint(
        path: '/api/users/{id}',
        method: 'GET',
        summary: '获取用户详情',
        description: '根据用户ID获取详细信息',
        order: 3
    )]
    #[Api\Header(name: 'Authorization', type: 'string', required: true, example: 'Bearer token', description: '认证令牌')]
    #[Api\Response(status: 200, description: '成功', schema: [
        'code' => 200,
        'data' => [
            'id' => 1,
            'name' => '张三',
            'email' => 'zhangsan@example.com',
            'phone' => '13800138000',
            'avatar' => 'https://example.com/avatar.jpg',
            'created_at' => '2024-01-01 00:00:00',
            'updated_at' => '2024-01-01 00:00:00'
        ]
    ])]
    #[Api\Response(status: 404, description: '用户不存在', schema: [
        'code' => 404,
        'message' => '用户不存在'
    ])]
    public function show(Request $request, int $id)
    {
        // Your implementation here
        return json([
            'code' => 200,
            'data' => [
                'id' => $id,
                'name' => '张三',
                'email' => 'zhangsan@example.com',
            ],
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/users/{id}",
     *     method="PUT",
     *     summary="更新用户",
     *     description="更新用户信息，可以部分更新",
     *     order=4
     * )
     * @Api\BodyParam(name="name", type="string", example="李四", description="用户姓名")
     * @Api\BodyParam(name="email", type="string", example="lisi@example.com", description="邮箱地址")
     * @Api\BodyParam(name="phone", type="string", example="13900139000", description="手机号码")
     * @Api\Response(status=200, description="更新成功")
     * @Api\Response(status=404, description="用户不存在")
     */
    #[Api\Endpoint(
        path: '/api/users/{id}',
        method: 'PUT',
        summary: '更新用户',
        description: '更新用户信息，可以部分更新',
        order: 4
    )]
    #[Api\BodyParam(name: 'name', type: 'string', example: '李四', description: '用户姓名')]
    #[Api\BodyParam(name: 'email', type: 'string', example: 'lisi@example.com', description: '邮箱地址')]
    #[Api\BodyParam(name: 'phone', type: 'string', example: '13900139000', description: '手机号码')]
    #[Api\Response(status: 200, description: '更新成功')]
    #[Api\Response(status: 404, description: '用户不存在')]
    public function update(Request $request, int $id)
    {
        // Your implementation here
        return json([
            'code' => 200,
            'message' => '更新成功',
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/users/{id}",
     *     method="DELETE",
     *     summary="删除用户",
     *     description="根据用户ID删除用户（软删除）",
     *     order=5,
     *     deprecated=false
     * )
     * @Api\Response(status=200, description="删除成功")
     * @Api\Response(status=404, description="用户不存在")
     */
    #[Api\Endpoint(
        path: '/api/users/{id}',
        method: 'DELETE',
        summary: '删除用户',
        description: '根据用户ID删除用户（软删除）',
        order: 5
    )]
    #[Api\Response(status: 200, description: '删除成功')]
    #[Api\Response(status: 404, description: '用户不存在')]
    public function destroy(Request $request, int $id)
    {
        // Your implementation here
        return json([
            'code' => 200,
            'message' => '删除成功',
        ]);
    }

    /**
     * @Api\Endpoint(
     *     path="/api/users/login",
     *     method="POST",
     *     summary="用户登录",
     *     description="使用邮箱和密码登录，返回 JWT Token",
     *     order=6
     * )
     * @Api\BodyParam(name="email", type="string", required=true, example="zhangsan@example.com", description="邮箱地址")
     * @Api\BodyParam(name="password", type="string", required=true, example="******", description="密码")
     * @Api\Response(status=200, description="登录成功", schema={
     *     "code": 200,
     *     "message": "登录成功",
     *     "data": {
     *         "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
     *         "expires_in": 3600,
     *         "user": {"id": 1, "name": "张三"}
     *     }
     * })
     * @Api\Response(status=401, description="认证失败", schema={
     *     "code": 401,
     *     "message": "邮箱或密码错误"
     * })
     */
    #[Api\Endpoint(
        path: '/api/users/login',
        method: 'POST',
        summary: '用户登录',
        description: '使用邮箱和密码登录，返回 JWT Token',
        order: 6
    )]
    #[Api\BodyParam(name: 'email', type: 'string', required: true, example: 'zhangsan@example.com', description: '邮箱地址')]
    #[Api\BodyParam(name: 'password', type: 'string', required: true, example: '******', description: '密码')]
    #[Api\Response(status: 200, description: '登录成功', schema: [
        'code' => 200,
        'message' => '登录成功',
        'data' => [
            'token' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...',
            'expires_in' => 3600,
            'user' => ['id' => 1, 'name' => '张三']
        ]
    ])]
    #[Api\Response(status: 401, description: '认证失败', schema: [
        'code' => 401,
        'message' => '邮箱或密码错误'
    ])]
    public function login(Request $request)
    {
        $email = $request->post('email');
        $password = $request->post('password');

        // Your implementation here
        return json([
            'code' => 200,
            'message' => '登录成功',
            'data' => [
                'token' => 'your-jwt-token-here',
                'expires_in' => 3600,
                'user' => ['id' => 1, 'name' => '张三'],
            ],
        ]);
    }
}
