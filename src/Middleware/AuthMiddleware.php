<?php

namespace Dasher\WebmanDocs\Middleware;

use support\Request;
use support\Response;

class AuthMiddleware
{
    /**
     * Process the request
     */
    public function process(Request $request, callable $handler): Response
    {
        $config = config('plugin.dasher.webman-docs.app', []);

        // If auth is not enabled, skip
        if (!($config['auth']['enabled'] ?? false)) {
            return $handler($request);
        }

        $token = $config['auth']['token'] ?? '';

        if (empty($token)) {
            return json([
                'success' => false,
                'error' => 'API documentation authentication token not configured',
            ], 403);
        }

        // Get authorization header
        $authHeader = $request->header('Authorization', '');
        $queryToken = $request->get('token', '');

        // Check token in header or query parameter
        $providedToken = '';

        if (strpos($authHeader, 'Bearer ') === 0) {
            $providedToken = substr($authHeader, 7);
        } elseif (!empty($queryToken)) {
            $providedToken = $queryToken;
        }

        if ($providedToken !== $token) {
            return json([
                'success' => false,
                'error' => 'Unauthorized: Invalid or missing authentication token',
            ], 401);
        }

        return $handler($request);
    }
}
