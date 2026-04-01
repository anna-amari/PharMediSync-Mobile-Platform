<?php
namespace App\Controllers\Api;
use App\Models\UserModel;

class AuthController extends BaseApiController {
    public function login() {
        $this->cors();
        $json = $this->request->getJSON(true);
        $email = $json['email'] ?? '';
        $pass  = $json['password'] ?? '';

        $model = new UserModel();
        $user = $model->findByEmail($email);

        if (!$user || !$model->verifyPassword($pass, $user['password_hash'])) {
            return $this->failUnauthorized('Invalid email or password');
        }

        return $this->ok([
            'token' => bin2hex(random_bytes(16)), // Dummy token for PWA
            'user'  => $model->publicData($user)
        ], 'Login successful');
    }
}