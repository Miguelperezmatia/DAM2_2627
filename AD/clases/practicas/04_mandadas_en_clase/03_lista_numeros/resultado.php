<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<?php

    function generar_letra_aleatoria()
    {
        $letras = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

        $aleatorio = rand(0, strlen($letras) - 1);

        return $letras[$aleatorio];
    }

    function generar_palabra_aleatoria($numero_letras)
    {   
        $palabra = "";

        for($i=0; $i < $numero_letras; $i++)
            {
                $letra = generar_letra_aleatoria();
                $palabra .= $letra;
            }

        return $palabra;
    }

    function generar_todas_palabras($numero_palabras, $numero_letras)
    {
        $palabras = [];

        for($i=0; $i < $numero_palabras; $i++)
                $palabras[] = generar_palabra_aleatoria($numero_letras);
            
        return $palabras;
    }

    $palabras = [];

    if(isset($_POST["numero_palabras"]) && isset($_POST["numero_letras"]))
        {
            $numero_palabras = $_POST["numero_palabras"];
            $numero_letras = $_POST["numero_letras"];

            $palabras = generar_todas_palabras($numero_palabras, $numero_letras);
        }

?>
        <ul>
            <?php
                
                for($i = 0; $i < count($palabras); $i++)
                    echo "<li>$palabras[$i]</li>";
              ?>
        </ul>
        

</body>
</html>
