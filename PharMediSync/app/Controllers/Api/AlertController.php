<?php
namespace App\Controllers\Api;

class AlertController extends BaseApiController {
    public function index() {
        $this->cors();
        $userId = $this->request->getGet('user_id');
        $db = \Config\Database::connect();
        $q  = $db->table('alerts')->orderBy('created_at','DESC');
        if ($userId) $q->where('user_id',$userId);
        return $this->ok($q->get()->getResultArray());
    }
    public function markRead($id) {
        $this->cors();
        $db = \Config\Database::connect();
        $db->table('alerts')->where('id',$id)->update(['is_read'=>1]);
        return $this->ok([],'Marked as read');
    }
}