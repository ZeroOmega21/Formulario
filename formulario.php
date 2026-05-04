<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Formulario</title>
</head>
<body>
    <h1>Formulario</h1>
    <form action="procesar.php" method="post">
        <fieldset>
            <table>
                <tr>
                    <td><label for="nombre">Nombre:</label></td>
                    <td><input type="text" name="nombre" required></td>
                </tr>
                <tr>
                    <td><label for="Elije tu edad">Edad:</label></td>
                    <td>
                        <select name="edad" required>
                            <?php
                            for ($i = 1; $i < 100; $i++){
                                echo "<option value='$i'>$i</option>";
                            }
                            ?>
                        </select>
                </tr>
                <tr>
                    <td><label for="email">Correo Electrónico:</label></td>
                    <td><input type="email" name="email" required></td>
                </tr>
                <tr>
                    <td><label for="mensaje">Mensaje:</label></td>
                    <td><textarea name="mensaje" rows="4" cols="50" required></textarea></td>
                </tr>
                <tr>
                    <td><label for="color">¿Eres vegano?</label></td>
                    <td>
                        <input type="checkbox" name="vegano" value="1"> Sí
                <tr>
                    <td> <label for="Color_favorito">¿Cuál es tu color favorito?</label></td>
                    <td>
                        <input type="radio" name="color" value="rojo" required> Rojo
                        <input type="radio" name="color" value="azul"> Azul
                        <input type="radio" name="color" value="verde"> Verde
                    </td>
                </tr>
                    <td colspan="2"><input type="submit" value="Enviar"></td>
            </table>
        </fieldset>
    </form>
</body>
</html>