 <?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "inventario";

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>

 <?php
include 'conexion.php';

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$cantidad = $_POST['cantidad'];
$precio = $_POST['precio'];   

$sql = "INSERT INTO articulos (nombre, descripcion, cantidad, precio)
        VALUES ('$nombre', '$descripcion', $cantidad, $precio)";

if ($conn->query($sql) === TRUE) {
    echo "Artículo registrado con éxito";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>