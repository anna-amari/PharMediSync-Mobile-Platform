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
        'sku','barcode','name','description','health_tip',
        'category_id','emoji','buy_price','is_rentable',
        'rent_daily','rent_weekly','rent_monthly',
        'stock_qty','stock_low_threshold',
        'batch_no','mfg_date','exp_date','status',
    ];

    protected $useTimestamps = true;

    // // ── Scan by SKU or barcode ────────────────────────────
    // public function findByCode(string $code): ?array
    // {
    //     $code = strtoupper(trim($code));
    //     return $this->where('sku', $code)
    //                 ->orWhere('barcode', $code)
    //                 ->where('status', 'active')
    //                 ->join('categories c', 'c.id = products.category_id', 'left')
    //                 ->select('products.*, c.name as category_name, c.icon as category_icon')
    //                 ->first();
    // }
public function findByCode(string $code): ?array
{
    // Normalize input
    $code = strtoupper(trim($code));

    // Remove EVERYTHING except letters and numbers
    $code = preg_replace('/[^A-Z0-9]/', '', $code);

    return $this->where('UPPER(sku)', $code)
                ->orWhere('UPPER(barcode)', $code)
                ->where('status', 'active')
                ->join('categories c', 'c.id = products.category_id', 'left')
                ->select('products.*, c.name as category_name, c.icon as category_icon')
                ->first();
}
    // ── Rentable products list ────────────────────────────
    public function getRentable(): array
    {
        return $this->where('is_rentable', 1)
                    ->where('status', 'active')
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
            'label'  => $qty === 0 ? 'Out of Stock' : ($qty <= $low ? "Low Stock ({$qty} unit" . ($qty > 1 ? 's' : '') . ')' : "In Stock ({$qty} unit" . ($qty > 1 ? 's' : '') . ')'),
            'status' => $qty === 0 ? 'out' : ($qty <= $low ? 'low' : 'ok'),
        ];
    }

    // ── Formatted product for API response ───────────────
    public function formatForApi(array $p): array
    {
        $stock = self::stockStatus($p);
        return [
            'id'            => (int) $p['id'],
            'sku'           => $p['sku'],
            'barcode'       => $p['barcode'],
            'name'          => $p['name'],
            'description'   => $p['description'],
            'health_tip'    => $p['health_tip'],
            'category'      => $p['category_name'] ?? 'General',
            'category_icon' => $p['category_icon'] ?? '📦',
            'emoji'         => $p['emoji'],
            'buy_price'     => (float) $p['buy_price'],
            'buy_price_fmt' => '₱' . number_format($p['buy_price'], 0),
            'is_rentable'   => (bool) $p['is_rentable'],
            'rent'          => $p['is_rentable'] ? [
                'daily'   => ['price' => (float) $p['rent_daily'],   'fmt' => '₱' . number_format($p['rent_daily'], 0)],
                'weekly'  => ['price' => (float) $p['rent_weekly'],  'fmt' => '₱' . number_format($p['rent_weekly'], 0)],
                'monthly' => ['price' => (float) $p['rent_monthly'], 'fmt' => '₱' . number_format($p['rent_monthly'], 0)],
                'breakeven_days' => $p['rent_daily'] > 0 ? ceil($p['buy_price'] / $p['rent_daily']) : null,
            ] : null,
            'stock'         => $stock,
            'batch_no'      => $p['batch_no'],
            'mfg_date'      => $p['mfg_date'],
            'exp_date'      => $p['exp_date'],
        ];
    }
}
