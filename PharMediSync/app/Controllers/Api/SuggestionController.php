<?php
namespace App\Controllers\Api;

class SuggestionController extends BaseApiController {
    public function index() {
        $this->cors();
        $db = \Config\Database::connect();
        $rows = $db->table('suggestions s')
            ->join('users u','u.id = s.user_id','left')
            ->select('s.*, u.name as user_name')
            ->orderBy('s.created_at','DESC')->get()->getResultArray();
        return $this->ok($rows);
    }
    public function create() {
        $this->cors();
        $d = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        $db->table('suggestions')->insert([
            'user_id'      => $d['user_id'],
            'product_name' => $d['product_name'],
            'status'       => 'pending',
        ]);
        return $this->created(['id'=>$db->insertID()],'Submitted');
    }
}