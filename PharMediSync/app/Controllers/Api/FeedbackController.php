<?php
// app/Controllers/Api/FeedbackController.php — v3

namespace App\Controllers\Api;

class FeedbackController extends BaseApiController
{
    public function create()
    {
        $this->cors();
        $data    = $this->request->getJSON(true) ?? $this->request->getPost();
        $message = trim($data['message'] ?? '');
        if (!$message) return $this->badRequest('Message is required.');

        $db = \Config\Database::connect();
        $db->table('feedback')->insert([
            'user_id' => isset($data['user_id']) ? (int) $data['user_id'] : null,
            'type'    => in_array($data['type'] ?? '', ['feedback','suggestion']) ? $data['type'] : 'feedback',
            'message' => $message,
        ]);
        return $this->created([], 'Thank you for your feedback!');
    }

    // POST /api/v1/ratings — store OR product rating
    public function rating()
    {
        $this->cors();
        $d      = $this->request->getJSON(true) ?? [];
        $rating = (int) ($d['rating'] ?? 0);
        $type   = $d['type'] ?? 'store'; // 'store' or 'product'

        if ($rating < 1 || $rating > 5) return $this->badRequest('Rating must be 1–5.');

        $db = \Config\Database::connect();

        if ($type === 'product') {
            if (empty($d['product_id'])) return $this->badRequest('product_id required for product rating.');
            // Upsert rating
            $existing = $db->table('product_ratings')
                ->where('user_id',(int)($d['user_id']??0))
                ->where('product_id',(int)$d['product_id'])
                ->get()->getRowArray();
            if ($existing) {
                $db->table('product_ratings')->where('id',$existing['id'])->update(['rating'=>$rating,'comment'=>$d['comment']??null]);
            } else {
                $db->table('product_ratings')->insert([
                    'user_id'    => (int)($d['user_id']??0),
                    'product_id' => (int)$d['product_id'],
                    'rating'     => $rating,
                    'comment'    => $d['comment'] ?? null,
                ]);
            }
            // Recalculate avg
            $stats = $db->query("SELECT AVG(rating) as avg, COUNT(*) as cnt FROM product_ratings WHERE product_id=?",[[(int)$d['product_id'],'int']])->getRowArray();
            $db->table('products')->where('id',(int)$d['product_id'])->update(['avg_rating'=>round($stats['avg'],2),'rating_count'=>$stats['cnt']]);
        } else {
            $db->table('store_ratings')->insert([
                'user_id' => isset($d['user_id']) ? (int)$d['user_id'] : null,
                'rating'  => $rating,
                'comment' => $d['comment'] ?? null,
            ]);
        }

        return $this->created(['rating' => $rating], 'Rating submitted!');
    }

    // GET /api/v1/ratings?type=store|product&product_id=X
    public function getRatings()
    {
        $this->cors();
        $type      = $this->request->getGet('type') ?? 'store';
        $productId = $this->request->getGet('product_id');
        $db        = \Config\Database::connect();

        if ($type === 'product' && $productId) {
            $rows = $db->table('product_ratings pr')
                ->join('users u','u.id = pr.user_id','left')
                ->select('pr.*, u.name as reviewer')
                ->where('pr.product_id',(int)$productId)
                ->orderBy('pr.created_at','DESC')
                ->get()->getResultArray();
            $avg = count($rows) ? array_sum(array_column($rows,'rating'))/count($rows) : 0;
            return $this->ok(['reviews'=>$rows,'avg'=>round($avg,1),'count'=>count($rows)]);
        }

        // Store ratings summary
        $row = $db->query("SELECT AVG(rating) as avg, COUNT(*) as `count` FROM store_ratings")->getRowArray();
        return $this->ok(['avg'=>round($row['avg']??0,1),'count'=>(int)($row['count']??0)]);
    }
}
