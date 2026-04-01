<?php
// app/Models/RentalModel.php

namespace App\Models;

use CodeIgniter\Model;

class RentalModel extends Model
{
    protected $table      = 'rentals';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id','product_id','tier','rent_price',
        'deposit','start_date','end_date','return_date',
        'status','late_fee','notes',
    ];

    protected $useTimestamps = true;

    public function getDeposit(string $sku): float
    {
        $deposits = [
            'MR-003' => 500.00,
            'RE-001' => 300.00,
            'DD-001' => 200.00,
            'MR-004' => 300.00,
        ];
        return $deposits[$sku] ?? 200.00;
    }

    public function getLateFee(string $sku): float
    {
        $fees = [
            'MR-003' => 50.00,
            'RE-001' => 30.00,
            'DD-001' => 20.00,
        ];
        return $fees[$sku] ?? 20.00;
    }

    public function getUserRentals(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->join('products p', 'p.id = rentals.product_id', 'left')
                    ->select('rentals.*, p.name as product_name, p.emoji, p.sku')
                    ->orderBy('rentals.created_at', 'DESC')
                    ->findAll();
    }
}
