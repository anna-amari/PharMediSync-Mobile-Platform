<?php
namespace App\Controllers\Api;

class TaskController extends BaseApiController {
    
    public function index() {
        $this->cors();
        $db = \Config\Database::connect();
        $tasks = $db->table('tasks t')
            ->join('users a','a.id = t.assigned_to','left')
            ->select('t.*, a.name as assigned_name')
            ->orderBy('t.due_date','ASC')->get()->getResultArray();
        return $this->ok($tasks);
    }

    public function create() {
        $this->cors();
        $d = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        $db->table('tasks')->insert([
            'title'       => $d['title'] ?? '',
            'description' => $d['description'] ?? '',
            'priority'    => $d['priority'] ?? 'medium',
            'status'      => 'pending',
            'due_date'    => $d['due_date'] ?? null
        ]);
        return $this->respondCreated(['success'=>true, 'id'=>$db->insertID()]);
    }

    public function update($id = null) {
        $this->cors();
        $d = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        $db->table('tasks')->where('id',$id)->update($d);
        return $this->ok([],'Updated');
    }

    public function delete($id = null) {
        $this->cors();
        $db = \Config\Database::connect();
        $db->table('tasks')->where('id',$id)->delete();
        return $this->ok([],'Deleted');
    }
}