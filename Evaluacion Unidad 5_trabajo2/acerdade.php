<!DOCTYPE html>
<html lang="es-mx">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acerca de</title>
        <style>
        body{
            margin:0;
            padding:0;
            font-family: Arial, Helvetica, sans-serif;
            background:#f0f2f5;
        }
        header{
            background:#0d6efd;
            color:white;
            padding:20px;
            text-align:center;
        }
        .contenedor{
            width:80%;
            max-width:800px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.2);
            text-align:center;
        }
        h1{
            margin-top:0;
            color:#0d6efd;
        }
        h2{
            color:#333;
        }
        p{
            font-size:18px;
            color:#444;
        }
        img{
            width:250px;
            margin-top:20px;
            border-radius:15px;
            border:5px solid #0d6efd;
        }
        footer{
            margin-top:30px;
            padding:15px;
            background:#222;
            color:white;
            text-align:center;
        }
        </style>
        
    </head>
    <body>
        <header>
            <h1>Acerca De</h1>
        </header>
        <div class="contenedor">
            <?php
            echo "<h2>Trabajo de Evaluación Unidad 5</h2>";
            echo "<p><b>Nombre del estudiante:</b> Alexis Cuevas Sanchez</p>";
            echo "<p><b>No. de control:</b> 24090862</p>";
            echo "<p><b>Aplicación STEM en PHP para calcular la aceleración de gravedad en la Estación Espacial Internacional.</b></p>";
            ?>
            <img src="images/yo.jpeg" alt="Foto del estudiante">
        </div>
        
        <footer>
            <?php
            echo "Instituto Tecnológico de Zacatepec";
            ?>
            
        </footer>
    </body>
</html>