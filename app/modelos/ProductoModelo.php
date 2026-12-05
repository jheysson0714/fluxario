<?php
class ProductoModelo {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar(): array {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM producto p
                INNER JOIN categoria c ON p.id_categoria = c.id_categoria
                WHERE p.estado = 1
                ORDER BY p.id_producto DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function crear(array $datos): bool {
        $sql = "INSERT INTO producto
                (codigo_sku, nombre, descripcion, precio_venta, precio_costo, iva, stock, stock_minimo, stock_maximo, ubicacion_stock, estado, id_categoria)
                VALUES (:sku, :nombre, :desc, :pventa, :pcosto, 19, :stock, :smin, :smax, :ubic, 1, :cat)";
        return $this->pdo->prepare($sql)->execute([
            ':sku'    => $datos['codigo_sku'],
            ':nombre' => $datos['nombre'],
            ':desc'   => $datos['descripcion'] ?? '',
            ':pventa' => (int) $datos['precio_venta'],
            ':pcosto' => (int) $datos['precio_costo'],
            ':stock'  => (int) $datos['stock'],
            ':smin'   => (int) ($datos['stock_minimo'] ?: 5),
            ':smax'   => (int) ($datos['stock_maximo'] ?: 100),
            ':ubic'   => $datos['ubicacion_stock'] ?: 'Bodega Principal',
            ':cat'    => (int) $datos['id_categoria'],
        ]);
    }

    public function actualizar(array $datos): bool {
        $sql = "UPDATE producto
                SET codigo_sku = :sku, nombre = :nombre, precio_venta = :pventa,
                    precio_costo = :pcosto, stock = :stock, stock_minimo = :smin,
                    ubicacion_stock = :ubic, id_categoria = :cat
                WHERE id_producto = :id";
        return $this->pdo->prepare($sql)->execute([
            ':sku'    => $datos['codigo_sku'],
            ':nombre' => $datos['nombre'],
            ':pventa' => (int) $datos['precio_venta'],
            ':pcosto' => (int) $datos['precio_costo'],
            ':stock'  => (int) $datos['stock'],
            ':smin'   => (int) ($datos['stock_minimo'] ?: 5),
            ':ubic'   => $datos['ubicacion_stock'] ?: 'Bodega Principal',
            ':cat'    => (int) $datos['id_categoria'],
            ':id'     => (int) $datos['id_producto'],
        ]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->pdo->prepare("UPDATE producto SET estado = 0 WHERE id_producto = :id");
        return $stmt->execute([':id' => $id]);
    }
}
