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

    /* ===================== Inicio de sesión con Google ===================== */

    // Busca un usuario por el ID único que Google asigna a cada cuenta ("sub")
    public function buscarPorGoogleId(string $googleId): ?array {
        // Prepara la consulta con un parámetro para evitar inyección SQL
        $stmt = $this->pdo->prepare("SELECT * FROM usuario WHERE google_id = :gid LIMIT 1");
        // Ejecuta la consulta reemplazando :gid por el ID de Google
        $stmt->execute([':gid' => $googleId]);
        // Toma la primera fila encontrada (o false si no hay ninguna)
        $fila = $stmt->fetch();
        // Devuelve el usuario como arreglo, o null si no existe
        return $fila ?: null;
    }

    // Registra un usuario nuevo que entró por primera vez con Google
    public function crearDesdeGoogle(string $googleId, string $correo, string $nombre): bool {
        // Inserta solo los datos que da Google; documento, teléfono, dirección y contraseña quedan en NULL
        $sql = "INSERT INTO usuario (google_id, nombre, correo, rol, estado)
                VALUES (:gid, :nombre, :correo, 'Empleado', 1)";
        // Prepara la consulta
        $stmt = $this->pdo->prepare($sql);
        // Ejecuta la inserción con los valores reales; devuelve true si se guardó
        return $stmt->execute([
            ':gid'    => $googleId,   // ID único de la cuenta de Google
            ':nombre' => $nombre,     // Nombre que muestra Google
            ':correo' => $correo,     // Correo verificado por Google
        ]);
    }

    // Vincula una cuenta de Google a un usuario que ya existía (registrado antes con contraseña)
    public function vincularGoogle(int $idUsuario, string $googleId): bool {
        // Prepara la actualización del campo google_id de ese usuario
        $stmt = $this->pdo->prepare("UPDATE usuario SET google_id = :gid WHERE id_usuario = :id");
        // Ejecuta la actualización; devuelve true si se guardó
        return $stmt->execute([':gid' => $googleId, ':id' => $idUsuario]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->pdo->prepare("UPDATE usuario SET estado = 0 WHERE id_usuario = :id");
        return $stmt->execute([':id' => $id]);
    }
}
