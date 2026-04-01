<?php
namespace App\Controllers\Api;
use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController {
    protected function cors() {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") die();
    }
    protected function ok($data = [], $msg = 'Success') {
        return $this->respond(['success' => true, 'message' => $msg, 'data' => $data], 200);
    }
    protected function created($data = [], $msg = 'Created') {
        return $this->respond(['success' => true, 'message' => $msg, 'data' => $data], 201);
    }
    protected function badRequest($msg = 'Bad Request') {
        return $this->fail($msg, 400);
    }
}