<?php
$accion = $_GET['accion'] ?? '';
$esApi = in_array($accion, ['apiGetFiltros', 'listar'], true);
try {
    require __DIR__ . '/config/conexion.php';
    require __DIR__ . '/models/Producto.php';
    require __DIR__ . '/controllers/ProductosController.php';
    $c = new ProductosController(new Producto($pdo));
    switch ($accion) {
        case 'apiGetFiltros': $c->apiGetFiltros(); break;
        case 'listar': $c->listar(); break;
        default: $c->index();
    }
} catch (PDOException $e) {
    http_response_code(500);
    $mensaje = 'No se pudo consultar MySQL. Revisa el servicio, el puerto, las credenciales y la base catalogo_eav.';
    if ($esApi) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => $mensaje], JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/plain; charset=utf-8');
        echo $mensaje;
    }
}
