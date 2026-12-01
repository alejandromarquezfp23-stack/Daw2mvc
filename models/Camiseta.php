<?php

// Especializa el producto base con la talla propia de una camiseta.
include_once("models/Producto.php");

class Camiseta extends Producto
{
    public function __construct($nombre = null, $talla = null, $precio = null)
    {
        parent::__construct($nombre, $talla, $precio);
    }
}
