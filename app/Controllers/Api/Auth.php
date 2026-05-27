<?php

namespace App\Controllers\Api;

use App\Controllers\BaseApiController;
use App\Libraries\AuthContext;
use App\Libraries\JwtService;
use App\Models\UserModel;

class Auth extends BaseApiController
{

    public function register()
    {
        $data = $this->input();

        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[6]|max_length[100]',
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->respond([
                'errors' => $this->validator->getErrors()
            ]);
        }

        $users = new UserModel();

        $id = $users->insert([
            'name'     => trim($data['name']),
            'email'    => strtolower(trim($data['email'])),
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ], true);

        $user = $users->find($id);

        unset($user['password']);

        return $this->respondCreated($user);
    }


    public function login()
    {
        $data = $this->input();

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->respond([
                'errors' => $this->validator->getErrors()
            ]);
        }

        $users = new UserModel();

        $user = $users->findByEmail(strtolower(trim($data['email'])));

        if (!$user || !password_verify($data['password'], $user['password'])) {
            return $this->respond([
                'message' => 'Invalid email or password'
            ]);
        }

        $jwt = new JwtService();

        $tokenData = $jwt->issue((int)$user['id'], [
            'email' => $user['email'],
        ]);

        unset($user['password']);

        return $this->respond([
            'user'  => $user,
            'token' => $tokenData['token'],
            'token_type' => 'Bearer',
            'expires_in' => $tokenData['expires_in'],
            'expires_at' => $tokenData['expires_at'],
        ]);
    }


    public function profile()
    {
        $userId = AuthContext::userId();

        $user = (new UserModel())->find($userId);

        if (!$user) {
            return $this->respond([
                'message' => 'User not found'
            ]);
        }

        unset($user['password']);

        return $this->respond($user);
    }
}
