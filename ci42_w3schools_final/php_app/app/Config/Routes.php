<?php
namespace Config;

$routes = Services::routes();

if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Públicas
$routes->get('/',                 'Home::index');
$routes->get('/login',            'Auth::login');
$routes->post('/login',           'Auth::attempt');
$routes->get('/logout',           'Auth::logout');

// Cualquier usuario autenticado
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/catalogo',         'Catalog::index');
    $routes->get('/catalogo/search',  'Catalog::search');
    // Carrito (solo cliente)
    $routes->get('/carrito',                'CartController::index');
    $routes->post('/carrito/add/(:num)',    'CartController::add/$1');
    $routes->post('/carrito/update/(:num)', 'CartController::update/$1');
    $routes->get('/carrito/remove/(:num)',  'CartController::remove/$1');
    $routes->get('/carrito/clear',          'CartController::clear');
    $routes->get('/carrito/checkout',       'CartController::checkout');
    $routes->post('/carrito/place',         'CartController::place');
    // Mis pedidos (cliente)
    $routes->get('/mis-pedidos',         'MyOrders::index');
    $routes->get('/mis-pedidos/(:num)',  'MyOrders::show/$1');
    $routes->get('/mis-pedidos/(:num)/factura', 'Invoice::show/$1');
    // Perfil
    $routes->get('/perfil',  'Profile::index');
    $routes->post('/perfil/foto', 'Profile::uploadPhoto');
});

// Dashboard, lectura general, CRUD limitado: admin + empleado
$routes->group('', ['filter' => 'auth:admin,empleado'], static function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');

    // Búsquedas AJAX
    $routes->get('/search/products',          'Search::products');
    $routes->get('/search/customers',         'Search::customers');
    $routes->get('/search/employees',         'Search::employees');
    $routes->get('/search/(:segment)',        'Search::generic/$1');

    // Categorías / Proveedores - lectura
    $routes->get('/categories', 'Categories::index');
    $routes->get('/suppliers',  'Suppliers::index');
    $routes->get('/employees',  'Employees::index');
    $routes->get('/shippers',   'Shippers::index');

    // Clientes (CRUD básico para empleado)
    $routes->get('/customers',                'Customers::index');
    $routes->get('/customers/create',         'Customers::create');
    $routes->post('/customers/store',         'Customers::store');
    $routes->get('/customers/editar/(:num)',  'Customers::editar/$1');
    $routes->post('/customers/update/(:num)', 'Customers::update/$1');

    // Productos (CRUD para empleado, sin eliminar)
    $routes->get('/products',                 'Products::index');
    $routes->get('/products/create',          'Products::create');
    $routes->post('/products/store',          'Products::store');
    $routes->get('/products/editar/(:num)',   'Products::editar/$1');
    $routes->post('/products/update/(:num)',  'Products::update/$1');

    // Órdenes - solo lectura + workflow
    $routes->get('/orders',                                        'Orders::index');
    $routes->get('/orders/detalles/(:num)',                        'Orders::detalles/$1');
    // Workflow de estado (empleado + admin)
    $routes->post('/orders/(:num)/take',                   'OrderStatus::take/$1');
    $routes->post('/orders/(:num)/transition/(:segment)', 'OrderStatus::transition/$1/$2');
    // Factura (empleado + admin)
    $routes->get('/orders/(:num)/invoice', 'Invoice::show/$1');

    // Reportes
    $routes->get('/reports',           'Reports::index');
    $routes->get('/reports/mine',      'Reports::mine');
    $routes->get('/reports/audit',     'Reports::audit');
    $routes->get('/reports/admin-log', 'Reports::adminLog');
});

// Solo admin
$routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
    // Orders - solo admin puede crear, editar, eliminar
    $routes->get('/orders/create',                                 'Orders::create');
    $routes->post('/orders/store',                                 'Orders::store');
    $routes->get('/orders/editar/(:num)',                          'Orders::editar/$1');
    $routes->post('/orders/update/(:num)',                         'Orders::update/$1');
    $routes->post('/orders/detalle_store/(:num)',                  'Orders::detalleStore/$1');
    $routes->get('/orders/detalle_editar/(:num)/(:num)',           'Orders::detalleEditar/$1/$2');
    $routes->post('/orders/detalle_update/(:num)/(:num)',          'Orders::detalleUpdate/$1/$2');
    // Categorías
    $routes->get('/categories/create',            'Categories::create');
    $routes->post('/categories/store',            'Categories::store');
    $routes->get('/categories/editar/(:num)',     'Categories::editar/$1');
    $routes->post('/categories/update/(:num)',    'Categories::update/$1');
    $routes->get('/categories/delete/(:num)',     'Categories::delete/$1');
    // Proveedores
    $routes->get('/suppliers/create',             'Suppliers::create');
    $routes->post('/suppliers/store',             'Suppliers::store');
    $routes->get('/suppliers/editar/(:num)',      'Suppliers::editar/$1');
    $routes->post('/suppliers/update/(:num)',     'Suppliers::update/$1');
    $routes->get('/suppliers/delete/(:num)',      'Suppliers::delete/$1');
    // Clientes
    $routes->get('/customers/delete/(:num)',      'Customers::delete/$1');
    // Empleados
    $routes->get('/employees/create',             'Employees::create');
    $routes->post('/employees/store',             'Employees::store');
    $routes->get('/employees/editar/(:num)',      'Employees::editar/$1');
    $routes->post('/employees/update/(:num)',     'Employees::update/$1');
    $routes->get('/employees/delete/(:num)',      'Employees::delete/$1');
    // Envíos
    $routes->get('/shippers/create',              'Shippers::create');
    $routes->post('/shippers/store',              'Shippers::store');
    $routes->get('/shippers/editar/(:num)',       'Shippers::editar/$1');
    $routes->post('/shippers/update/(:num)',      'Shippers::update/$1');
    $routes->get('/shippers/delete/(:num)',       'Shippers::delete/$1');
    // Productos
    $routes->get('/products/delete/(:num)',       'Products::delete/$1');
    // Órdenes
    $routes->get('/orders/delete/(:num)',                          'Orders::delete/$1');
    $routes->get('/orders/detalle_delete/(:num)/(:num)',           'Orders::detalleDelete/$1/$2');
    $routes->post('/orders/(:num)/reassign',                        'OrderStatus::reassign/$1');
    // Usuarios
    $routes->get('/users',                        'Users::index');
    $routes->get('/users/create',                 'Users::create');
    $routes->post('/users/store',                 'Users::store');
    $routes->get('/users/editar/(:num)',          'Users::editar/$1');
    $routes->post('/users/update/(:num)',         'Users::update/$1');
    $routes->get('/users/delete/(:num)',          'Users::delete/$1');
});

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
