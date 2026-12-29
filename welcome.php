<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMPY</title>
    <style>
        .centrar-imagen {
            display: block;
            margin-left: auto;
            margin-right: auto;
            max-width: 100%;
            height: auto;
        }
        .centrar-boton {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .boton-naranja {
            background-color: #fc3305; /* Color naranja */
            color: white;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 5px;
        }
        .boton-naranja:hover {
            background-color: #005cb9; /* Color naranja más oscuro para el hover */
        }
        .footer {
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        @media (max-width: 600px) {
            .boton-naranja {
                width: 100%;
                padding: 15px;
                font-size: 18px;
            }
        }
    </style>
	<script defer src="https://widget.tochat.be/bundle.js?key=d31b610e-fd8e-4291-9157-793cb468a607"></script>
    <link rel="shortcut icon" href="images/ico/favicon.png">
</head>
<body>
    <?php
        // Ruta de la imagen
        $rutaImagen = 'images/hero-header/exito.jpg';
        echo "<img src='$rutaImagen' alt='Registro exitoso' class='centrar-imagen'>";

        // Color del footer
        $colorFooter = '#26262a'; // Cambia este valor para modificar el color del footer
        echo "<div class='footer' style='background-color: $colorFooter;'>
                © 2024 EMPY. Todos los derechos reservados.
              </div>";
    ?>
    <div class="centrar-boton">
        <a href="login.php"><button class="boton-naranja">Ingresar</button></a>
    </div>
</body>
</html>
