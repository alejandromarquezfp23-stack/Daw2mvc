<?php
// Consultas para crear, modificar y recuperar ofertas promocionales.
require_once __DIR__ . '/../config/DataBase.php';
require_once __DIR__ . '/../models/ofertas.php';

class ofertasDAO {
    public static function selectAll() {
        $sql = 'SELECT id, nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa FROM ofertas ORDER BY id';
        $conexion = DataBase::connect();
        $consulta = $conexion->query($sql);
        $listaOfertas = [];
        while ($oferta = $consulta->fetch_object('ofertas')) {
            $listaOfertas[] = $oferta;
        }
        $consulta->close();
        $conexion->close();

        return $listaOfertas;
    }

    public static function selectByID($id) {
        $sql = 'SELECT id, nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa FROM ofertas WHERE id = ?';
        $conexion = DataBase::connect();
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('i', $id);
        $consulta->execute();
        $oferta = $consulta->get_result()->fetch_object('ofertas');
        $consulta->close();
        $conexion->close();
        return $oferta ?: null;
    }

    public static function selectByCodigo($codigo) {
        $sql = 'SELECT id, nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa FROM ofertas WHERE codigo = ?';
        $conexion = DataBase::connect();
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('s', $codigo);
        $consulta->execute();
        $oferta = $consulta->get_result()->fetch_object('ofertas');
        $consulta->close();
        $conexion->close();
        return $oferta ?: null;
    }

    public static function selectProductosEnOferta() {
        $sql = "SELECT p.id, p.nombre, p.descripcion, p.precio, p.imagen, o.nombre AS oferta_nombre, o.valor AS descuento_porcentaje
            FROM ofertas o
            INNER JOIN oferta_producto op ON op.oferta_id = o.id
            INNER JOIN productos p ON p.id = op.producto_id
            WHERE o.activa = 1
                AND o.tipo = 'descuento'
                AND o.codigo IS NULL
                AND o.fecha_inicio <= NOW()
                AND (o.fecha_fin IS NULL OR o.fecha_fin >= NOW())
                AND o.valor > 0
                AND o.valor <= 100
                AND p.activo = 1
            ORDER BY p.id";
        $conexion = DataBase::connect();
        $consulta = $conexion->query($sql);
        $productos = [];

        while ($producto = $consulta->fetch_assoc()) {
            $productos[] = $producto;
        }

        $consulta->close();
        $conexion->close();
        return $productos;
    }

    public static function selectDescuentoActivoPorProducto($productoId) {
        $sql = "SELECT o.valor
            FROM ofertas o
            INNER JOIN oferta_producto op ON op.oferta_id = o.id
            WHERE op.producto_id = ?
                AND o.activa = 1
                AND o.tipo = 'descuento'
                AND o.codigo IS NULL
                AND o.fecha_inicio <= NOW()
                AND (o.fecha_fin IS NULL OR o.fecha_fin >= NOW())
                AND o.valor > 0
                AND o.valor <= 100
            ORDER BY o.valor DESC
            LIMIT 1";
        $conexion = DataBase::connect();
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param('i', $productoId);
        $consulta->execute();
        $resultado = $consulta->get_result()->fetch_assoc();
        $consulta->close();
        $conexion->close();

        return $resultado ? (float) $resultado['valor'] : null;
    }

    public static function insert(ofertas $oferta) {
        $sql = 'INSERT INTO ofertas (nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $conexion = DataBase::connect();
        $consulta = $conexion->prepare($sql);
        $nombre = $oferta->getNombre();
        $descripcion = $oferta->getDescripcion();
        $tipo = $oferta->getTipo();
        $valor = $oferta->getValor();
        $codigo = $oferta->getCodigo();
        $fechaInicio = $oferta->getFechaInicio();
        $fechaFin = $oferta->getFechaFin();
        $activa = $oferta->getActiva();
        $consulta->bind_param('sssdsssi', $nombre, $descripcion, $tipo, $valor, $codigo, $fechaInicio, $fechaFin, $activa);
        $consulta->execute();
        $id = $conexion->insert_id;
        $consulta->close();
        $conexion->close();
        return $id;
    }

    public static function update(ofertas $oferta) {
        $sql = 'UPDATE ofertas SET nombre = ?, descripcion = ?, tipo = ?, valor = ?, codigo = ?, fecha_inicio = ?, fecha_fin = ?, activa = ? WHERE id = ?';
        $conexion = DataBase::connect();
        $consulta = $conexion->prepare($sql);
        $nombre = $oferta->getNombre();
        $descripcion = $oferta->getDescripcion();
        $tipo = $oferta->getTipo();
        $valor = $oferta->getValor();
        $codigo = $oferta->getCodigo();
        $fechaInicio = $oferta->getFechaInicio();
        $fechaFin = $oferta->getFechaFin();
        $activa = $oferta->getActiva();
        $id = $oferta->getId();
        $consulta->bind_param('sssdsssii', $nombre, $descripcion, $tipo, $valor, $codigo, $fechaInicio, $fechaFin, $activa, $id);
        $resultado = $consulta->execute();
        $consulta->close();
        $conexion->close();
        return $resultado;
    }

    public static function delete($id) {
        $conexion = DataBase::connect();
        $conexion->begin_transaction();

        $consultaRelaciones = $conexion->prepare('DELETE FROM oferta_producto WHERE oferta_id = ?');
        $consultaRelaciones->bind_param('i', $id);
        $relacionesEliminadas = $consultaRelaciones->execute();
        $consultaRelaciones->close();

        if (!$relacionesEliminadas) {
            $conexion->rollback();
            $conexion->close();
            return false;
        }

        $consulta = $conexion->prepare('DELETE FROM ofertas WHERE id = ?');
        $consulta->bind_param('i', $id);
        $resultado = $consulta->execute();
        $consulta->close();
        if ($resultado) {
            $conexion->commit();
        } else {
            $conexion->rollback();
        }
        $conexion->close();
        return $resultado;
    }

    public static function selectAllJSON() {
        $sql = 'SELECT id, nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa FROM ofertas ORDER BY id';
        $conexion = DataBase::connect();
        $consulta = $conexion->query($sql);
        $listaOfertas = [];
        while ($oferta = $consulta->fetch_assoc()) {
            $listaOfertas[] = $oferta;
        }
        $consulta->close();
        $conexion->close();

        return $listaOfertas;
    }
}
?>