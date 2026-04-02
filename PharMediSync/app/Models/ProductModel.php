<?php
// app/Models/ProductModel.php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'sku','barcode_type','barcode','name','description','usage_info',
        'instructions','health_tip','category_id','emoji','image_url',
        'youtube_link','price','brand_name','manufacturer',
        'is_rentable','rent_daily','rent_weekly','rent_monthly',
        'stock_qty','stock_low_threshold','status',
    ];

    protected $useTimestamps = true;

    // ── Scan by SKU or barcode ────────────────────────────
    public function findByCode(string $code): ?array
    {
        $code = strtoupper(trim($code));
        $code = preg_replace('/[^A-Z0-9]/', '', $code);

        return $this->where('UPPER(sku)', $code)
                    ->orWhere('UPPER(barcode)', $code)
                    ->where('status', 'Available')
                    ->join('categories c', 'c.id = products.category_id', 'left')
                    ->select('products.*, c.name as category_name, c.icon as category_icon')
                    ->first();
    }

    // ── Rentable products list ────────────────────────────
    public function getRentable(): array
    {
        return $this->where('is_rentable', 1)
                    ->where('status', 'Available')
                    ->join('categories c', 'c.id = products.category_id', 'left')
                    ->select('products.*, c.name as category_name')
                    ->findAll();
    }

    // ── Stock status helper ───────────────────────────────
    public static function stockStatus(array $product): array
    {
        $qty = (int) $product['stock_qty'];
        $low = (int) ($product['stock_low_threshold'] ?? 3);
        return [
            'qty'    => $qty,
            'label'  => $qty === 0
                ? 'Out of Stock'
                : ($qty <= $low
                    ? "Low Stock ({$qty} unit" . ($qty > 1 ? 's' : '') . ')'
                    : "In Stock ({$qty} unit" . ($qty > 1 ? 's' : '') . ')'),
            'status' => $qty === 0 ? 'out' : ($qty <= $low ? 'low' : 'ok'),
        ];
    }

    // ── Extract YouTube video ID from any YouTube URL ─────
    // Handles: youtu.be/ID  |  youtube.com/watch?v=ID
    //          youtube.com/embed/ID  |  youtube.com/shorts/ID
    public static function extractYouTubeId(?string $url): ?string
    {
        if (!$url) return null;
        $pattern = '/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/|v\/))([A-Za-z0-9_\-]{11})/';
        return preg_match($pattern, $url, $m) ? $m[1] : null;
    }

    // ── Formatted product for API response ───────────────
    public function formatForApi(array $p): array
    {
        $stock = self::stockStatus($p);
        $ytId  = self::extractYouTubeId($p['youtube_link'] ?? null);
        $price = (float) ($p['price'] ?? $p['buy_price'] ?? 0);

        return [
            // ── Identity ─────────────────────────────────
            'id'            => (int) $p['id'],
            'sku'           => $p['sku'],
            'barcode'       => $p['barcode'],
            'barcode_type'  => $p['barcode_type']  ?? null,
            'name'          => $p['name'],
            'emoji'         => $p['emoji'],
            'image_url'     => $p['image_url']     ?? null,

            // ── Taxonomy ─────────────────────────────────
            'category'      => $p['category_name'] ?? 'General',
            'category_icon' => $p['category_icon'] ?? '📦',
            'brand_name'    => $p['brand_name']    ?? null,
            'manufacturer'  => $p['manufacturer']  ?? null,

            // ── Content ──────────────────────────────────
            'description'   => $p['description']   ?? null,
            'usage_info'    => $p['usage_info']    ?? null,
            'instructions'  => $p['instructions']  ?? null,
            'health_tip'    => $p['health_tip']    ?? null,

            // ── YouTube ──────────────────────────────────
            'youtube_link'  => $p['youtube_link']  ?? null,
            'youtube_id'    => $ytId,
            'youtube_embed' => $ytId
                ? "https://www.youtube.com/embed/{$ytId}?rel=0&modestbranding=1"
                : null,
            'youtube_thumb' => $ytId
                ? "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg"
                : null,

            // ── Pricing ──────────────────────────────────
            'buy_price'     => $price,
            'buy_price_fmt' => '₱' . number_format($price, 0),

            // ── Rental ───────────────────────────────────
            'is_rentable'   => (bool) $p['is_rentable'],
            'rent'          => $p['is_rentable'] ? [
                'daily'   => [
                    'price' => (float) $p['rent_daily'],
                    'fmt'   => '₱' . number_format($p['rent_daily'], 0),
                ],
                'weekly'  => [
                    'price' => (float) $p['rent_weekly'],
                    'fmt'   => '₱' . number_format($p['rent_weekly'], 0),
                ],
                'monthly' => [
                    'price' => (float) $p['rent_monthly'],
                    'fmt'   => '₱' . number_format($p['rent_monthly'], 0),
                ],
                'breakeven_days' => $p['rent_daily'] > 0
                    ? (int) ceil($price / $p['rent_daily'])
                    : null,
            ] : null,

            // ── Stock ────────────────────────────────────
            'stock'         => $stock,
            'batch_no'      => $p['batch_no']  ?? null,
            'mfg_date'      => $p['mfg_date']  ?? null,
            'exp_date'      => $p['exp_date']  ?? null,
        ];
    }
}