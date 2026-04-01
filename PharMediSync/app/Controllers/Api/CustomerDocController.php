<?php
namespace App\Controllers\Api;

class CustomerDocController extends BaseApiController {
    private string $uploadPath = WRITEPATH . 'uploads/customer_docs/';

    public function index() {
        $this->cors();
        $db = \Config\Database::connect();
        $docs = $db->table('customer_docs cd')
            ->join('users u','u.id = cd.user_id','left')
            ->join('users s','s.id = cd.captured_by','left')
            ->select('cd.*, u.name as customer_name, u.email as customer_email, s.name as staff_name')
            ->orderBy('cd.captured_at','DESC')->get()->getResultArray();
        return $this->ok($docs);
    }

    public function create() {
        $this->cors();
        $d = $this->request->getJSON(true);
        if (empty($d['image_base64'])) return $this->badRequest('Image required');

        $base64  = preg_replace('/^data:image\/\w+;base64,/','',$d['image_base64']);
        $imgData = base64_decode($base64);
        if (!is_dir($this->uploadPath)) mkdir($this->uploadPath, 0755, true);

        $fileName = 'selfie_' . time() . '.jpg';
        file_put_contents($this->uploadPath . $fileName, $imgData);

        $db = \Config\Database::connect();
        $db->table('customer_docs')->insert([
            'user_id'     => $d['user_id'],
            'doc_type'    => 'selfie',
            'file_path'   => 'writable/uploads/customer_docs/' . $fileName,
            'captured_by' => $d['captured_by'],
            'captured_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->created(['doc_id'=>$db->insertID()], 'Saved');
    }
}