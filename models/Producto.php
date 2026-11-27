<?php
class Producto {
    public function __construct(private PDO $db) {}
    public function categorias() {
        return $this->db->query('SELECT * FROM categorias ORDER BY id')->fetchAll();
    }
    public function filtros($categoria) {
        $sql = 'SELECT DISTINCT a.id, a.nombre, v.valor FROM atributos a JOIN valores_productos v ON a.id=v.atributo_id JOIN productos p ON p.id=v.producto_id WHERE p.id_categoria=? ORDER BY a.id,v.valor';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoria]);
        $filtros = [];
        foreach ($stmt->fetchAll() as $fila) {
            $id = $fila['id'];
            $filtros[$id]['id'] = $id;
            $filtros[$id]['nombre'] = $fila['nombre'];
            $filtros[$id]['valores'][] = $fila['valor'];
        }
        return array_values($filtros);
    }
    public function listar($categoria, $buscar, $filtros) {
        $sql = 'SELECT p.id,p.nombre,c.nombre AS categoria FROM productos p JOIN categorias c ON c.id=p.id_categoria WHERE p.nombre LIKE ?';
        $params = ['%'.$buscar.'%'];
        if ($categoria) { $sql .= ' AND p.id_categoria=?'; $params[]=$categoria; }
        foreach ($filtros as $id=>$valor) {
            if ($valor === '' || !is_string($valor)) continue;
            $sql .= ' AND EXISTS (SELECT 1 FROM valores_productos v WHERE v.producto_id=p.id AND v.atributo_id=? AND v.valor=?)';
            $params[]=(int)$id; $params[]=$valor;
        }
        $stmt=$this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
