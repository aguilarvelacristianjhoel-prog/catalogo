<?php
class ProductosController {
    public function __construct(private Producto $modelo) {}
    public function index() {
        $categorias=$this->modelo->categorias();
        require __DIR__.'/../views/productos.php';
    }
    public function apiGetFiltros() {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->modelo->filtros((int)($_GET['categoria_id'] ?? 0)), JSON_UNESCAPED_UNICODE);
    }
    public function listar() {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->modelo->listar((int)($_GET['categoria_id'] ?? 0), (string)($_GET['buscar'] ?? ''), (array)($_GET['filtros'] ?? [])), JSON_UNESCAPED_UNICODE);
    }
}
