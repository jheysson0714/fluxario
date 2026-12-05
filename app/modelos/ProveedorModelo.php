<?php
class ProveedorModelo {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar(): array {
        return $this->pdo->query("SELECT * FROM proveedor WHERE estado = 1 ORDER BY id_proveedor DESC")->fetchAll();
    }

    public function crear(array $datos): bool {
        $sql = "INSERT INTO proveedor (nit, nombre, direccion, telefono, correo, dia_entrega, estado)
                VALUES (:nit, :nombre, :dir, :tel, :correo, :entrega, 1)";
        return $this->pdo->prepare($sql)->execute([
            ':nit'     => $datos['nit'],
            ':nombre'  => $datos['nombre'],
            ':dir'     => $datos['direccion'] ?: 'Bogotá',
            ':tel'     => $datos['telefono'] ?: '3000000000',
            ':correo'  => $datos['correo'] ?: 'contacto@proveedor.com',
            ':entrega' => $datos['dia_entrega'] ?: date('Y-m-d'),
        ]);
    }

    public function actualizar(array $datos): bool {
        $sql = "UPDATE proveedor
                SET nit = :nit, nombre = :nombre, direccion = :dir, telefono = :tel, correo = :correo
                WHERE id_proveedor = :id";
        return $this->pdo->prepare($sql)->execute([
            ':nit'    => $datos['nit'],
            ':nombre' => $datos['nombre'],
            ':dir'    => $datos['direccion'],
            ':tel'    => $datos['telefono'],
            ':correo' => $datos['correo'],
            ':id'     => (int) $datos['id_proveedor'],
        ]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->pdo->prepare("UPDATE proveedor SET estado = 0 WHERE id_proveedor = :id");
        return $stmt->execute([':id' => $id]);
    }
}
