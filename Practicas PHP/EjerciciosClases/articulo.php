<?php
class Articulo
{
    const IVA = 0.23;
    public static $numProductos = 0;
    public $codigo;
    public function __construct(string $cod)
    {
        self::$numProductos++;
        $this->codigo = $cod;
    }

    public function mostrarResumen(): string
    {
        return "El producto " . $this->codigo . " es el número " . self::$numProductos;
    }
}
$p = new Articulo("PS5");
//Compruebo si un objeto es instancia de una clase

if ($p instanceof Articulo) {

    echo "<br>Es un objeto y es de la clase ". get_class($p)."<br>";
    //Creo un alias de la clase Articulo
    class_alias("Articulo", "AliasArticulo");
    //Creo un objeto usando el alias
    $c = new AliasArticulo("Nintendo Switch");
    echo "<br>Un artículo es un " . get_class($c);
    print_r(get_class_methods("Articulo"));
    print_r(get_class_vars("Articulo"));
    print_r(get_object_vars($p));

    if (method_exists($p, "mostrarResumen")) {
         echo"<br>";
        echo $p->mostrarResumen();
        echo"<br>";
        echo $c->mostrarResumen();
    }
}