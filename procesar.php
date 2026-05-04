<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Resultado</title>
</head>
<body>
    <div class="resultado-container">
        <h2>Confirmación de Envío</h2>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre     = ($_POST["nombre"]);
            $edad       = ($_POST["edad"]);
            $email      = ($_POST["email"]);
            $mensaje    = ($_POST["mensaje"]);
            $vegano     = isset($_POST["vegano"]);   
            $color      = ($_POST["color"]);
            echo "<p><strong>Nombre:</strong> $nombre</p>";
            echo "<p><strong>Edad:</strong> $edad</p>";
            echo "<p><strong>Correo Electrónico:</strong> $email</p>";
            echo "<p><strong>Mensaje:</strong> $mensaje</p>";
            if ($vegano) {
                echo "<p><strong>¿Eres vegano?</strong> Sí</p>";
            } else {
                echo "<p><strong>¿Eres vegano?</strong> No</p>";
            }
            switch ($color) {
                case "rojo":
                    echo "<p style='color:red'><strong>Color Favorito:</strong> Rojo</p>";
                    break;
                case "azul":
                    echo "<p style='color:blue'><strong>Color Favorito:</strong> Azul</p>";
                    break;
                case "verde":
                    echo "<p style='color:green'><strong>Color Favorito:</strong> Verde</p>";
                    break;
                default:
                    echo "<p><strong>Color Favorito:</strong> No especificado</p>";
            }
            
        } else {
            echo "<p>No se han recibido datos del formulario.</p>";
        }
        ?>
        <br>
        <a href="formulario.php" style="color: #a3c4f3; text-decoration: none;">← Volver al formulario</a>
    </div>
</body>
</html>
<?php 
$datos_a_guardar = "Nombre: $nombre, Email: $email" . PHP_EOL;
file_put_contents("registro.txt", $datos_a_guardar, FILE_APPEND);
?>