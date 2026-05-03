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
            $nombre = htmlspecialchars($_POST['nombre']);
            $email = htmlspecialchars($_POST['email']);
            $mensaje = nl2br(htmlspecialchars($_POST['mensaje']));

            echo "<div class='dato-item'><span class='dato-label'>Nombre:</span> $nombre</div>";
            echo "<div class='dato-item'><span class='dato-label'>Email:</span> $email</div>";
            echo "<div class='dato-item'><span class='dato-label'>Mensaje:</span><p>$mensaje</p></div>";
        }
        ?>
        <br>
        <a href="formulario.php" style="color: #a3c4f3; text-decoration: none;">← Volver al formulario</a>
    </div>
</body>
</html>