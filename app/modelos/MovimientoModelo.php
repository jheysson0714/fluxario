<?php
class MovimientoModelo {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function resumenDashboard(): array {
        $totalProductos = (int) $this->pdo->query("SELECT COUNT(*) FROM producto WHERE estado = 1")->fetchColumn();
        $stockTotal     = (int) $this->pdo->query("SELECT COALESCE(SUM(stock), 0) FROM producto WHERE estado = 1")->fetchColumn();
        $stockBajo      = (int) $this->pdo->query("SELECT COUNT(*) FROM producto WHERE estado = 1 AND stock <= stock_minimo")->fetchColumn();
        $agotados       = (int) $this->pdo->query("SELECT COUNT(*) FROM producto WHERE estado = 1 AND stock = 0")->fetchColumn();
        $totalCompras   = (int) $this->pdo->query("SELECT COUNT(*) FROM compra WHERE estado = 1")->fetchColumn();
        $totalVentas    = (int) $this->pdo->query("SELECT COUNT(*) FROM venta WHERE estado_venta = 1")->fetchColumn();
        $totalAlertas   = (int) $this->pdo->query("SELECT COUNT(*) FROM advertencia WHERE estado = 1")->fetchColumn();

        return [
            'productos' => $totalProductos,
            'stock'     => $stockTotal,
            'bajo'      => $stockBajo,
            'agotados'  => $agotados,
            'compras'   => $totalCompras,
            'ventas'    => $totalVentas,
            'alertas'   => $totalAlertas,
        ];
    }

    public function listarCompras(): array {
        $sql = "SELECT c.id_compra, c.num_factura, c.fecha, c.monto_final,
                       pr.nombre AS proveedor, p.nombre AS producto, dc.cantidad, dc.costo_unitario
                FROM compra c
                INNER JOIN proveedor pr ON c.id_proveedor = pr.id_proveedor
                INNER JOIN Detalle_compra dc ON c.id_compra = dc.id_compra
                INNER JOIN producto p ON dc.id_producto = p.id_producto
                WHERE c.estado = 1
                ORDER BY c.id_compra DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function registrarCompra(int $idUsuario, int $idProveedor, int $idProducto, int $cantidad, int $costoUnitario): bool {
        try {
            $this->pdo->beginTransaction();

            $subTotal   = $cantidad * $costoUnitario;
            $iva        = (int) round($subTotal * 0.19);
            $montoFinal = $subTotal + $iva;
            $numFactura = 'FAC-' . date('Ymd-His');

            $stmtCompra = $this->pdo->prepare(
                "INSERT INTO compra (num_factura, fecha, sub_total, iva, monto_final, estado, id_usuario, id_proveedor)
                 VALUES (:fac, CURDATE(), :sub, :iva, :total, 1, :usr, :prov)"
            );
            $stmtCompra->execute([
                ':fac'   => $numFactura,
                ':sub'   => $subTotal,
                ':iva'   => $iva,
                ':total' => $montoFinal,
                ':usr'   => $idUsuario,
                ':prov'  => $idProveedor,
            ]);

            $idCompra = (int) $this->pdo->lastInsertId();

            // El trigger trg_detalle_compra_ai de FINAL.sql suma el stock automáticamente
            $stmtDet = $this->pdo->prepare(
                "INSERT INTO Detalle_compra (id_compra, id_producto, cantidad, costo_unitario)
                 VALUES (:compra, :prod, :cant, :costo)"
            );
            $stmtDet->execute([
                ':compra' => $idCompra,
                ':prod'   => $idProducto,
                ':cant'   => $cantidad,
                ':costo'  => $costoUnitario,
            ]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function obtenerClienteGeneral(): int {
        $id = $this->pdo->query("SELECT id_cliente FROM cliente LIMIT 1")->fetchColumn();
        if ($id) {
            return (int) $id;
        }
        $this->pdo->exec(
            "INSERT INTO cliente (tipo_documento, num_documento, nombre, telefono, correo, direccion, autoriza_datos, fecha_autorizacion)
             VALUES ('CC', '222222222', 'Cliente Mostrador', '3000000000', 'mostrador@fluxario.com', 'Bogotá', 1, CURDATE())"
        );
        return (int) $this->pdo->lastInsertId();
    }

    public function listarVentas(): array {
        $sql = "SELECT v.id_venta, v.num_venta, v.fecha, v.monto_final, v.metodo_pago, v.estado_venta,
                       p.nombre AS producto, dv.cantidad, dv.precio_unitario
                FROM venta v
                INNER JOIN Detalle_venta dv ON v.id_venta = dv.id_venta
                INNER JOIN producto p ON dv.id_producto = p.id_producto
                ORDER BY v.id_venta DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function registrarVenta(int $idUsuario, int $idProducto, int $cantidad, int $precioUnitario, string $metodoPago = 'Efectivo'): bool {
        try {
            $this->pdo->beginTransaction();

            $idCliente  = $this->obtenerClienteGeneral();
            $subTotal   = $cantidad * $precioUnitario;
            $iva        = (int) round($subTotal * 0.19);
            $montoFinal = $subTotal + $iva;
            $numVenta   = 'VTA-' . date('Ymd-His');

            $stmtVenta = $this->pdo->prepare(
                "INSERT INTO venta (num_venta, fecha, sub_total, descuento, iva, monto_final, metodo_pago, estado_venta, id_usuario, id_cliente)
                 VALUES (:num, CURDATE(), :sub, 0, :iva, :total, :metodo, 1, :usr, :cli)"
            );
            $stmtVenta->execute([
                ':num'    => $numVenta,
                ':sub'    => $subTotal,
                ':iva'    => $iva,
                ':total'  => $montoFinal,
                ':metodo' => $metodoPago,
                ':usr'    => $idUsuario,
                ':cli'    => $idCliente,
            ]);

            $idVenta = (int) $this->pdo->lastInsertId();

            // El trigger trg_detalle_venta_ai valida stock y descuenta automáticamente
            $stmtDet = $this->pdo->prepare(
                "INSERT INTO Detalle_venta (id_venta, id_producto, cantidad, precio_unitario)
                 VALUES (:venta, :prod, :cant, :precio)"
            );
            $stmtDet->execute([
                ':venta'  => $idVenta,
                ':prod'   => $idProducto,
                ':cant'   => $cantidad,
                ':precio' => $precioUnitario,
            ]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function anularVenta(int $idVenta): bool {
        // El trigger trg_venta_au devuelve el stock automáticamente
        $stmt = $this->pdo->prepare("UPDATE venta SET estado_venta = 0 WHERE id_venta = :id");
        return $stmt->execute([':id' => $idVenta]);
    }

    public function listarAlertas(): array {
        $sql = "SELECT a.*, p.nombre AS producto, p.codigo_sku, p.stock, p.stock_minimo, p.stock_maximo
                FROM advertencia a
                INNER JOIN producto p ON a.id_producto = p.id_producto
                WHERE a.estado = 1
                ORDER BY a.id_advertencia DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function cerrarAlerta(int $idAdvertencia): bool {
        $stmt = $this->pdo->prepare("UPDATE advertencia SET estado = 0 WHERE id_advertencia = :id");
        return $stmt->execute([':id' => $idAdvertencia]);
    }
}
