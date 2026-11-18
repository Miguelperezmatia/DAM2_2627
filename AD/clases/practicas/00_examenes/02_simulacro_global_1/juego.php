<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php 
        function generar_numero_aleatorio()
        {
            return rand(1, 5);
        }

        function comprobar($numero_usuario, $numero_secreto)
        {
            return $numero_usuario === $numero_secreto;
        }
    
    ?>


    <?php 


        if(empty($_POST))
            {
                $numero_aleatorio = generar_numero_aleatorio();
                $intentos = 3;
            }
        else 
            {
                $numero = (int)$_POST["numero"];
                $numero_aleatorio = (int)$_POST["numero_aleatorio"];
                $intentos = (int)$_POST["intentos"];

                if(comprobar($numero, $numero_aleatorio))
                    {
                        header("Location: resultado.php?estado=ganado&intentos_restantes=$intentos");
                        exit();
                    }
                else
                    {
                        $intentos -= 1;

                        if($intentos === 0)
                            {
                                header("Location: resultado.php?estado=perdido");
                                exit();
                            }
                        else
                            {
                                echo "¡Fallaste, prueba otra vez!";
                                echo "Número de intentos $intentos";
                            }
                    }

            }

            echo 
                
                "<form action='juego.php', method='post'>

                    <input type='number' name = 'numero' required>

                    <input type='hidden' name='numero_aleatorio' value='$numero_aleatorio'>
                    <input type='hidden' name='intentos' value='$intentos'>

                    <input type='submit' value='ENVIAR'>
                </form>";


    ?>
    


</body>
</html>