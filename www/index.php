<?php
$conn = new mysqli("db", "egibide", "12345Abcde", "examen-reto2");
if($conn->connect_error) {
	die ("Error de conexion: " . $conn->connect_error);
}
echo "<h1>Conectado correctamente a MYSQL desde PHP</h1>";
echo "<h1>Hecho por Jose Miguel Gallego Claveria</h1>";

?>
