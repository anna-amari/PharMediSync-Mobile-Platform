<?php
// app/Config/Routes.php — PharMediSync v3 · Robin Rose Trading

use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */

$routes->options('(:any)', function() {
    return response()
        ->setHeader('Access-Control-Allow-Origin', '*')
        ->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
        ->setStatusCode(204);
});

// ── PWA Entry Points ─────────────────────────────────────────
$routes->get('/',              'Home::customer');   
$routes->get('staff',          'Home::staff');      
$routes->get('manifest.json',  'Home::manifest');
$routes->get('sw.js',          'Home::sw');

// ── AUTH ──────────────────────────────────────────────────────
$routes->group('api/v1/auth', function ($routes) {
    $routes->post('login',    'Api\AuthController::login');
    $routes->post('register', 'Api\AuthController::register');
    $routes->post('logout',   'Api\AuthController::logout');
    $routes->get('me',        'Api\AuthController::me');
});

// ── PRODUCTS / SCAN ───────────────────────────────────────────
$routes->group('api/v1', function ($routes) {
    $routes->get('products',            'Api\ProductController::index');
    $routes->get('products/(:segment)', 'Api\ProductController::show/$1');
   $routes->post('scan/log',           'Api\ProductController::logScan');
$routes->post('scan/inbound',       'Api\ProductController::inboundScan');
$routes->post('scan/outbound',      'Api\ProductController::outboundScan');
$routes->post('scan/goodreceipt',   'Api\ProductController::goodReceiptScan');
$routes->get('scan/(:segment)',     'Api\ProductController::scan/$1');
    $routes->get('categories',          'Api\ProductController::categories');
});


// ── iRENT ─────────────────────────────────────────────────────
$routes->group('api/v1/rentals', function ($routes) {
    $routes->get('/',           'Api\RentalController::index');
    $routes->post('/',          'Api\RentalController::create');
    $routes->get('(:num)',      'Api\RentalController::show/$1');
    $routes->put('(:num)',      'Api\RentalController::update/$1');
    $routes->get('user/(:num)','Api\RentalController::byUser/$1');
});

// ── ORDERS ────────────────────────────────────────────────────
$routes->group('api/v1/orders', function ($routes) {
    $routes->post('/',           'Api\OrderController::create');
    $routes->get('user/(:num)', 'Api\OrderController::byUser/$1');
});

// ── ARTICLES ──────────────────────────────────────────────────
$routes->group('api/v1/articles', function ($routes) {
    $routes->get('/',       'Api\ArticleController::index');
    $routes->get('(:num)',  'Api\ArticleController::show/$1');
});

// ── FEEDBACK & RATINGS ────────────────────────────────────────
$routes->post('api/v1/feedback',        'Api\FeedbackController::create');
$routes->post('api/v1/ratings',         'Api\FeedbackController::rating');
$routes->get('api/v1/ratings',          'Api\FeedbackController::getRatings');

// ── STAFF: TASKS & ALERTS ─────────────────────────────────────
$routes->group('api/v1/tasks', function ($routes) {
    $routes->get('/',           'Api\TaskController::index');
    $routes->post('/',          'Api\TaskController::create');
    $routes->put('(:num)',      'Api\TaskController::update/$1');
    $routes->delete('(:num)',   'Api\TaskController::delete/$1');
});
$routes->group('api/v1/alerts', function ($routes) {
    $routes->get('/',           'Api\AlertController::index');
    $routes->post('/',          'Api\AlertController::create');
    $routes->put('(:num)/read', 'Api\AlertController::markRead/$1');
});

// ── CUSTOMER DOCUMENTATION (Selfie + Date) ────────────────────
$routes->group('api/v1/customer-docs', function ($routes) {
    $routes->post('/',           'Api\CustomerDocController::create');  // Upload selfie
    $routes->get('/',            'Api\CustomerDocController::index');   // List all docs
    $routes->get('(:num)',       'Api\CustomerDocController::show/$1'); // Single doc
    $routes->get('user/(:num)', 'Api\CustomerDocController::byUser/$1');
});

// ── SUGGESTED PRODUCTS ────────────────────────────────────────
$routes->group('api/v1/suggestions', function ($routes) {
    $routes->get('/',      'Api\SuggestionController::index');
    $routes->post('/',     'Api\SuggestionController::create');
    $routes->put('(:num)', 'Api\SuggestionController::update/$1');
});
