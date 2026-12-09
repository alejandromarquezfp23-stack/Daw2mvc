<?php
// Consultas de productos, incluyendo listados, ordenaciones y datos para la API.
require_once __DIR__ . '/../config/DataBase.php';
require_once __DIR__ . '/../models/productos.php';
require_once __DIR__ . '/../models/ProductoEntrantes.php';
require_once __DIR__ . '/../models/ProductoPlatosPrincipales.php';
require_once __DIR__ . '/../models/ProductoPostres.php';
require_once __DIR__ . '/../models/ProductoBebidas.php';
require_once __DIR__ . '/../models/ProductoMenusDeOferta.php';
require_once __DIR__ . '/../models/ProductoCatalogo.php';

    class productosDAO {
        public static function crearDesdeFila(array $fila): productos {
            $clasesPorCategoria = [
                'Entrantes' => ProductoEntrantes::class,
                'Platos principales' => ProductoPlatosPrincipales::class,
                'Postres' => ProductoPostres::class,
                'Bebidas' => ProductoBebidas::class,
                'Menús de oferta' => ProductoMenusDeOferta::class
            ];

            $categoria = $fila['categoria_nombre'] ?? '';
            $clase = $clasesPorCategoria[$categoria] ?? ProductoCatalogo::class;

            return new $clase(
                $fila['id'] ?? null,
                $fila['categoria_id'] ?? null,
                $fila['nombre'] ?? null,
                $fila['descripcion'] ?? null,
                $fila['precio'] ?? null,
                $fila['imagen'] ?? null,
                $fila['activo'] ?? null
            );
        }

        public static function selectAll() {
            $sql = 'SELECT p.*, c.nombre AS categoria_nombre FROM productos p LEFT JOIN categorias c ON c.id = p.categoria_id';
            $conexion = DataBase::connect();
            $consulta = $conexion->query($sql);
            $productos = [];
            while ($fila = $consulta->fetch_assoc()) {
                $productos[] = self::crearDesdeFila($fila);
            }
            $consulta->close();
            $conexion->close();

            return $productos;
        }
        
        public static function selectByID($id) {
            $sql = 'SELECT p.*, c.nombre AS categoria_nombre FROM productos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.id = ?';
            $conexion = DataBase::connect();
            $consulta = $conexion->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $resultado = $consulta->get_result();
            $fila = $resultado->fetch_assoc();
            $consulta->close();
            $conexion->close();

            return $fila ? self::crearDesdeFila($fila) : null;
        }

        public static function insert(productos $producto) {
            $sql = 'INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, activo) VALUES (?, ?, ?, ?, ?, ?)';
            $conexion = DataBase::connect();
            $consulta = $conexion->prepare($sql);
            $categoria_id = $producto->getCategoriaId();
            $nombre = $producto->getNombre();
            $descripcion = $producto->getDescripcion();
            $precio = $producto->getPrecio();
            $imagen = $producto->getImagen();
            $activo = $producto->getActivo();

            $consulta->bind_param("issdsi", $categoria_id, $nombre, $descripcion, $precio, $imagen, $activo);
            $consulta->execute();
            $id = $conexion->insert_id;
            $consulta->close();
            $conexion->close();

            return $id;
        }

        public static function update(productos $producto) {
            $sql = 'UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, activo = ? WHERE id = ?';
            $conexion = DataBase::connect();
            $consulta = $conexion->prepare($sql);
            $categoria_id = $producto->getCategoriaId();
            $nombre = $producto->getNombre();
            $descripcion = $producto->getDescripcion();
            $precio = $producto->getPrecio();
            $imagen = $producto->getImagen();
            $activo = $producto->getActivo();
            $id = $producto->getId();

            $consulta->bind_param("issdsii", $categoria_id, $nombre, $descripcion, $precio, $imagen, $activo, $id);
            $resultado = $consulta->execute();
            $consulta->close();
            $conexion->close();
            return $resultado;
        }

        public static function delete($id) {
            $sql = 'DELETE FROM productos WHERE id = ?';
            $conexion = DataBase::connect();
            $consulta = $conexion->prepare($sql);
            $consulta->bind_param("i", $id);
            $resultado = $consulta->execute();
            $consulta->close();
            $conexion->close();
            return $resultado;
        }

        // Cuenta unidades de pedidos pagados y no cancelados para elegir el destacado.
        public static function selectMasPedido() {
            $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                INNER JOIN pedido_detalle pd ON pd.producto_id = p.id
                INNER JOIN pedidos pe ON pe.id = pd.pedido_id
                WHERE p.activo = 1 AND pe.estado_pago = 'pagado' AND pe.estado <> 'cancelado'
                GROUP BY p.id, p.categoria_id, p.nombre, p.descripcion, p.precio, p.imagen, p.activo, c.nombre
                ORDER BY SUM(pd.cantidad) DESC, p.id ASC
                LIMIT 1";

            $conexion = DataBase::connect();
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $fila = $consulta->get_result()->fetch_assoc();
            $consulta->close();
            $conexion->close();

            return $fila ? self::crearDesdeFila($fila) : null;
        }

        // Devuelve solo productos activos en un orden aleatorio para los destacados.
        public static function selectRandom() {
            $sql = "SELECT p.*, c.nombre AS categoria_nombre
                    FROM productos p
                    LEFT JOIN categorias c ON c.id = p.categoria_id
                    WHERE p.activo = 1
                    ORDER BY RAND()";
            $conexion = DataBase::connect();
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->get_result();
            $productos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $productos[] = self::crearDesdeFila($fila);
            }
            $consulta->close();
            $conexion->close();

            return $productos;
        }

        public static function selectOrderID() {
            $sql = 'SELECT p.*, c.nombre AS categoria_nombre
                    FROM productos p
                    LEFT JOIN categorias c ON c.id = p.categoria_id
                    ORDER BY p.id';
            $conexion = DataBase::connect();
            $consulta = $conexion->query($sql);
            $productos = [];
            while ($fila = $consulta->fetch_assoc()) {
                $productos[] = self::crearDesdeFila($fila);
            }
            $consulta->close();
            $conexion->close();

            return $productos;
        }

        public static function selectOrderNombre() {
            $sql = 'SELECT p.*, c.nombre AS categoria_nombre
                    FROM productos p
                    LEFT JOIN categorias c ON c.id = p.categoria_id
                    ORDER BY p.nombre';
            $conexion = DataBase::connect();
            $consulta = $conexion->query($sql);
            $productos = [];
            while ($fila = $consulta->fetch_assoc()) {
                $productos[] = self::crearDesdeFila($fila);
            }
            $consulta->close();
            $conexion->close();

            return $productos;
        }

        public static function selectOrderPrecio() {
            $sql = 'SELECT p.*, c.nombre AS categoria_nombre
                    FROM productos p
                    LEFT JOIN categorias c ON c.id = p.categoria_id
                    ORDER BY p.precio';
            $conexion = DataBase::connect();
            $consulta = $conexion->query($sql);
            $productos = [];
            while ($fila = $consulta->fetch_assoc()) {
                $productos[] = self::crearDesdeFila($fila);
            }
            $consulta->close();
            $conexion->close();

            return $productos;
        }

        public static function selectAllJSON() {
            $sql = 'SELECT * FROM productos';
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
    } 
?>