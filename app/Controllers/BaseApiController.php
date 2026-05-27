<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Common base class for all API controllers.
 * Keeps response shape consistent: { status, message, data }
 */
abstract class BaseApiController extends BaseController
{
    use ResponseTrait;

    protected function ok($data = null, string $message = 'OK'): ResponseInterface
    {
        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'status'  => true,
                'message' => $message,
                'data'    => $data,
            ]);
    }

    protected function created($data = null, string $message = 'Created'): ResponseInterface
    {
        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'status'  => true,
                'message' => $message,
                'data'    => $data,
            ]);
    }

    protected function fail(string $message, int $code = 400, $errors = null): ResponseInterface
    {
        $body = [
            'status'  => false,
            'message' => $message,
        ];
        if ($errors !== null) {
            $body['errors'] = $errors;
        }
        return $this->response->setStatusCode($code)->setJSON($body);
    }

    protected function notFound(string $message = 'Not found'): ResponseInterface
    {
        return $this->fail($message, 404);
    }

    /**
     * Get JSON or form body as array - works for both content types.
     */
    protected function input(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json) && ! empty($json)) {
            return $json;
        }
        return $this->request->getPost() ?: [];
    }
}
