<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

    <?php 
    
        $estado = $_GET["estado"];


        if($estado==="ganado")
            {
                $intentos = $_GET["intentos_restantes"];
                echo "Enhorabuena, ganaste y te sobraron $intentos intentos";
            }
        else
            {
                echo "Perdiste";
            }
    ?>


    <form action="juego.php" method="post">

        <input type="submit" value="VOLVER A JUGAR">

    </form>
    
</body>
</html>