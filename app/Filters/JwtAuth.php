<?php

namespace App\Filters;

use App\Libraries\AuthContext;
use App\Libraries\JwtService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Exception;

class JwtAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $jwt = new JwtService();

        $token = $jwt->extractFromHeader(
            $request->getHeaderLine('Authorization')
        );

        $response = Services::response();

        if (!$token) {
            return $response->setJSON([
                'message' => 'Token missing'
            ]);
        }

        try {

            $payload = $jwt->decode($token);

            $userId = (int) ($payload['sub'] ?? 0);

            if ($userId) {
                AuthContext::set($userId, $payload);
            }

        } catch (Exception $e) {

            return $response->setJSON([
                'message' => 'Invalid token'
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}