    <!--
        Un menú desplegable con numeros del 1 al 100 que representa el numero de palabras. 
        Otro que representa el numero de letras de cada palabra 
        
        Al enviarlo, otra página genera una lista HTML con palabras aleatorias dentro de una lista desordenada.
    -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    
    <form action="resultado.php" method="post">
        
        <div class='desplegable'>
            <label>NÚMERO DE PALABRAS:</label>
            <select name="numero_palabras">
                <?php 
                    
                    for($i=1; $i<=100; $i++)
                            echo "<option value='$i'>$i</option>";
                ?>
            </select>
        </div>

        <div class='desplegable'>
            <label>NÚMERO DE LETRAS:</label>
            <select name="numero_letras">
                <?php 
                    
                    for($i=3; $i<=6; $i++)
                            echo "<option value='$i'>$i</option>";
                ?>
            </select>
        </div>

        <div id='boton'>
            <input type="submit" value="ENVIAR">
        </div>
        
    </form>

</body>
</html>