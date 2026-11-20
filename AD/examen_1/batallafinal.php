<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1  id="titulo_chofo_saca">>CHOFO SACA</h1>

    <?php

        function generar_aleatorio()
        {
            return rand(1,10);
        }

        function comprobar($numero, $numero_aleatorio, $apuesta)
        {
            return match($apuesta)
            {
                "iguales" => $numero === $numero_aleatorio,
                "jugador_diferencia_1" => abs($numero - $numero_aleatorio) === 1,
                "jugador_diferencia_2" => abs($numero - $numero_aleatorio) === 2,
                default => "apuesta inválida",
            };
        }
    
        if(isset($_POST["numero"]) && isset($_POST["apuesta1"])  && isset($_POST["apuesta2"]))
        {
                $numero = (int)$_POST["numero"];
                $apuesta1 = $_POST["apuesta1"];
                $apuesta2 = $_POST["apuesta2"];

        $num_ale = generar_aleatorio();
                
        echo "<input type='number' value = '$num_ale' required>";

        if(comprobar($numero, $num_ale, $apuesta1) || comprobar($numero, $num_ale, $apuesta2))
            {
                echo "<h1>¡EDB!</h1>";
                echo "<p>Enhorabuena de la buena</p>";
            }
        else 
            {
                echo "<h3>OHHHH</h3>";
                echo "<p>Has perdido</p>";
            }
        }

    ?>
    
</body>
</html>