<?php
class UsuarioModelo {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function buscarPorCorreo(string $correo): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM usuario WHERE correo = :correo LIMIT 1");
        $stmt->execute([':correo' => $correo]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    public function listar(): array {
        $stmt = $this->pdo->query("SELECT id_usuario, num_documento, nombre, telefono, correo, direccion, rol, estado FROM usuario ORDER BY id_usuario DESC");
        return $stmt->fetchAll();
    }

    public function crear(array $datos): bool {
        $hash = password_hash($datos['contrasena'], PASSWORD_BCRYPT);
        $sql = "INSERT INTO usuario (num_documento, nombre, telefono, correo, direccion, contrasena, rol, estado)
                VALUES (:doc, :nombre, :tel, :correo, :dir, :clave, :rol, 1)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':doc'    => $datos['num_documento'],
            ':nombre' => $datos['nombre'],
            ':tel'    => $datos['telefono'] ?: 'Sin teléfono',
            ':correo' => $datos['correo'],
            ':dir'    => $datos['direccion'] ?: 'Bogotá',
            ':clave'  => $hash,
            ':rol'    => $datos['rol'] ?? 'Empleado',
        ]);
    }

    public function actualizar(array $datos): bool {
        if (!empty($datos['contrasena'])) {
            $hash = password_hash($datos['contrasena'], PASSWORD_BCRYPT);
            $sql = "UPDATE usuario
                    SET num_documento = :doc, nombre = :nombre, telefono = :tel,
                        correo = :correo, direccion = :dir, rol = :rol, estado = :estado, contrasena = :clave
                    WHERE id_usuario = :id";
            $params = [
                ':doc'    => $datos['num_documento'],
                ':nombre' => $datos['nombre'],
                ':tel'    => $datos['telefono'],
                ':correo' => $datos['correo'],
                ':dir'    => $datos['direccion'],
                ':rol'    => $datos['rol'],
                ':estado' => $datos['estado'],
                ':clave'  => $hash,
                ':id'     => $datos['id_usuario'],
            ];
        } else {
            $sql = "UPDATE usuario
                    SET num_documento = :doc, nombre = :nombre, telefono = :tel,
                        correo = :correo, direccion = :dir, rol = :rol, estado = :estado
                    WHERE id_usuario = :id";
            $params = [
                ':doc'    => $datos['num_documento'],
                ':nombre' => $datos['nombre'],
                ':tel'    => $datos['telefono'],
                ':correo' => $datos['correo'],
                ':dir'    => $datos['direccion'],
                ':rol'    => $datos['rol'],
                ':estado' => $datos['estado'],
                ':id'     => $datos['id_usuario'],
            ];
        }
        return $this->pdo->prepare($sql)->execute($params);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->pdo->prepare("UPDATE usuario SET estado = 0 WHERE id_usuario = :id");
        return $stmt->execute([':id' => $id]);
    }
}
