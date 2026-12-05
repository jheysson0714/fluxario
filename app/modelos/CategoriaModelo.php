<?php
class CategoriaModelo {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar(): array {
        $sql = "SELECT c.*, (SELECT COUNT(*) FROM producto p WHERE p.id_categoria = c.id_categoria AND p.estado = 1) AS total_productos
                FROM categoria c
                WHERE c.estado = 1
                ORDER BY c.id_categoria DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function crear(string $nombre, string $descripcion): bool {
        $stmt = $this->pdo->prepare("INSERT INTO categoria (nombre, descripcion, estado) VALUES (:nombre, :desc, 1)");
        return $stmt->execute([
            ':nombre' => $nombre,
            ':desc'   => $descripcion ?: 'Sin descripción',
        ]);
    }

    public function actualizar(int $id, string $nombre, string $descripcion): bool {
        $stmt = $this->pdo->prepare("UPDATE categoria SET nombre = :nombre, descripcion = :desc WHERE id_categoria = :id");
        return $stmt->execute([
            ':nombre' => $nombre,
            ':desc'   => $descripcion ?: 'Sin descripción',
            ':id'     => $id,
        ]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->pdo->prepare("UPDATE categoria SET estado = 0 WHERE id_categoria = :id");
        return $stmt->execute([':id' => $id]);
    }
}
