<?php

namespace App\Filters;

use App\Libraries\JWTHelper;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class JWTFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return response()->setJSON([
                'status'  => false,
                'message' => 'No token provided',
            ])->setStatusCode(401);
        }

        $token = substr($authHeader, 7); // strip "Bearer "

        $payload = JWTHelper::decode($token);

        if (!$payload) {
            return response()->setJSON([
                'status'  => false,
                'message' => 'Invalid or expired token',
            ])->setStatusCode(401);
        }

        // Attach decoded payload to request for use in controllers
        $request->jwtPayload = $payload;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing needed after
    }
}
