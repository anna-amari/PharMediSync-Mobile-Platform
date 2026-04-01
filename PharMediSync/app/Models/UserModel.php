<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model {
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','email','phone','password_hash','role','is_verified'];

    public function findByEmail(string $email) {
        return $this->where('email', $email)->first();
    }

    public function verifyPassword(string $plain, string $hash): bool {
        // This checks for the SHA256 hash you created in your SQL seed
        if (hash('sha256', $plain) === $hash) return true;
        // This checks for standard CI4 password_hash()
        return password_verify($plain, $hash);
    }

    public function publicData(array $user) {
        unset($user['password_hash']);
        return $user;
    }
}