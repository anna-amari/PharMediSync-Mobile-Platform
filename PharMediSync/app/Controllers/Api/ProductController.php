<?php
// app/Controllers/Api/ProductController.php — v4

namespace App\Controllers\Api;

use App\Models\ProductModel;
use CodeIgniter\RESTful\ResourceController;

class ProductController extends ResourceController
{
    protected ProductModel $model;
    protected $db;

    public function __construct()
    {
        $this->model = new ProductModel();
        $this->db    = \Config\Database::connect();
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    private function cors(): void
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
    }

    private function baseProductQuery()
    {
        return $this->model
            ->join('categories c', 'c.id = products.category_id', 'left')
            ->select('products.*, c.name as category_name, c.icon as category_icon');
    }

    // ----------------------------------------------------------------
    // GET /api/v1/products
    // ----------------------------------------------------------------

    public function index()
    {
        $this->cors();

        $rentable = $this->request->getGet('rentable');
        $cat      = $this->request->getGet('category');

        $builder = $this->baseProductQuery()->where('products.status', 'active');

        if ($rentable !== null) $builder->where('products.is_rentable', (int) $rentable);
        if ($cat)               $builder->where('c.slug', esc($cat));

        $products  = $builder->findAll();
        $formatted = array_map([$this->model, 'formatForApi'], $products);

        return $this->respond($formatted);
    }

    // ----------------------------------------------------------------
    // GET /api/v1/products/{identifier}
    // ----------------------------------------------------------------

    public function show($identifier = null)
    {
        $this->cors();

        if (!$identifier) return $this->fail('Identifier is required.', 400);

        $product = is_numeric($identifier)
            ? $this->baseProductQuery()->where('products.id', (int) $identifier)->first()
            : $this->model->findByCode($identifier);

        if (!$product) return $this->failNotFound("Product '{$identifier}' not found.");

        return $this->respond($this->model->formatForApi($product));
    }

    // ----------------------------------------------------------------
    // GET /api/v1/scan/{code}?mode=lookup|inbound|outbound|goodreceipt
    // ----------------------------------------------------------------

    public function scan($code = null)
    {
        $this->cors();

        if (!$code) return $this->fail('Scan code is required.', 400);

        $code    = strtoupper(trim($code));
        $mode    = $this->request->getGet('mode') ?? 'lookup';
        $mode    = in_array($mode, ['lookup', 'inbound', 'outbound', 'goodreceipt']) ? $mode : 'lookup';
        $product = $this->model->findByCode($code);

        $this->db->table('scan_logs')->insert([
            'user_id'    => null,
            'sku'        => $code,
            'mode'       => $mode,
            'result'     => $product ? 'found' : 'not_found',
            'ip_address' => $this->request->getIPAddress(),
        ]);

        if (!$product) {
            return $this->failNotFound("No product found for code: {$code}");
        }

        $formatted          = $this->model->formatForApi($product);
        $formatted['found'] = true;
        $formatted['mode']  = $mode;

        return $this->respond($formatted);
    }

    // ----------------------------------------------------------------
    // Stock adjustment endpoints
    // ----------------------------------------------------------------

    public function inboundScan()
    {
        $this->cors();
        return $this->_adjustStock('inbound', +1);
    }

    public function outboundScan()
    {
        $this->cors();
        return $this->_adjustStock('outbound', -1);
    }

    public function goodReceiptScan()
    {
        $this->cors();
        return $this->_adjustStock('goodreceipt', +1);
    }

    private function _adjustStock(string $mode, int $direction)
    {
        $data = $this->request->getJSON(true) ?? [];
        $sku  = strtoupper(trim($data['sku'] ?? ''));
        $qty  = abs((int) ($data['qty'] ?? 1));

        // Validate inputs
        if (!$sku)    return $this->fail('SKU is required.', 400);
        if ($qty < 1) return $this->fail('Quantity must be at least 1.', 400);

        $product = $this->model->findByCode($sku);
        if (!$product) return $this->failNotFound("SKU '{$sku}' not found.");

        $oldQty = (int) $product['stock_qty'];
        $change = $direction * $qty;
        $newQty = max(0, $oldQty + $change);

        // Wrap stock update + scan log in a transaction
        $this->db->transStart();

        $this->model->update($product['id'], ['stock_qty' => $newQty]);

        $this->db->table('scan_logs')->insert([
            'user_id'    => $data['user_id'] ?? null,
            'sku'        => $sku,
            'mode'       => $mode,
            'result'     => 'found',
            'qty_change' => $change,
            'notes'      => $data['notes'] ?? null,
            'ip_address' => $this->request->getIPAddress(),
        ]);

        $this->db->transComplete();

        if (!$this->db->transStatus()) {
            return $this->fail('Stock update failed. Please try again.');
        }

        // Separate alert types: low stock vs out of stock
        $threshold = (int) $product['stock_low_threshold'];

        if ($newQty === 0) {
            $this->db->table('alerts')->insert([
                'type'    => 'out_of_stock',
                'title'   => 'Out of Stock: ' . $product['name'],
                'message' => "SKU {$sku} is now out of stock.",
            ]);
        } elseif ($newQty <= $threshold) {
            $this->db->table('alerts')->insert([
                'type'    => 'low_stock',
                'title'   => 'Low Stock: ' . $product['name'],
                'message' => "SKU {$sku} has only {$newQty} unit(s) remaining (threshold: {$threshold}).",
            ]);
        }

        return $this->respond([
            'sku'     => $sku,
            'name'    => $product['name'],
            'old_qty' => $oldQty,
            'new_qty' => $newQty,
            'change'  => $change,
            'mode'    => $mode,
        ]);
    }

    // ----------------------------------------------------------------
    // POST /api/v1/scan/log
    // ----------------------------------------------------------------

    public function logScan()
    {
        $this->cors();

        $data   = $this->request->getJSON(true) ?? [];
        $sku    = strtoupper(trim($data['sku'] ?? ''));
        $mode   = in_array($data['mode'] ?? '', ['lookup', 'inbound', 'outbound', 'goodreceipt'])
                    ? $data['mode']
                    : 'lookup';
        $result = in_array($data['result'] ?? '', ['found', 'not_found']) ? $data['result'] : 'found';

        if (!$sku) return $this->fail('SKU is required.', 400);

        $this->db->table('scan_logs')->insert([
            'sku'        => $sku,
            'mode'       => $mode,
            'result'     => $result,
            'ip_address' => $this->request->getIPAddress(),
        ]);

        return $this->respond([]);
    }

    // ----------------------------------------------------------------
    // GET /api/v1/categories
    // ----------------------------------------------------------------

    public function categories()
    {
        $this->cors();
        $cats = $this->db->table('categories')->get()->getResultArray();
        return $this->respond($cats);
    }
}