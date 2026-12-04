-- Actualiza una base de datos existente sin borrar sus tablas ni sus datos.
USE `daw2mvc`;

UPDATE `categorias`
SET `nombre` = 'Menús de oferta',
    `descripcion` = 'Menús completos con un 10 % de descuento.'
WHERE `id` = 6;

INSERT INTO `ofertas` (`nombre`, `descripcion`, `tipo`, `valor`, `codigo`, `fecha_inicio`, `fecha_fin`, `activa`)
SELECT
  'Menús de oferta',
  'Disfruta de nuestros cuatro menús con un 10 % de descuento.',
  'descuento',
  10.00,
  NULL,
  CURRENT_TIMESTAMP,
  DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 1 YEAR),
  1
WHERE NOT EXISTS (
  SELECT 1
  FROM `ofertas`
  WHERE `nombre` = 'Menús de oferta'
    AND `tipo` = 'descuento'
    AND `codigo` IS NULL
);

INSERT IGNORE INTO `oferta_producto` (`oferta_id`, `producto_id`)
SELECT o.`id`, p.`id`
FROM `ofertas` o
INNER JOIN `productos` p ON p.`categoria_id` = 6
WHERE o.`nombre` = 'Menús de oferta'
  AND o.`tipo` = 'descuento'
  AND o.`codigo` IS NULL
  AND p.`nombre` LIKE 'Menú%';
