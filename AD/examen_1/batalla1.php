<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php 
        function generar_formulario(bool $deshabilitar, $action, $value, $id="")
        {
            $at_deshabilitar = $deshabilitar ? "disabled" : "";

            return 
            
            "<form action='$action' method='post'>

                <input id=$id type='submit' value='$value' $at_deshabilitar>

            </form>";
        }

        function generar_aleatorio()
        {
            return rand(1,3);
        }

        function comprobar($numero, $numero_aleatorio, $apuesta)
        {
            return match($apuesta)
            {
                "iguales" => $numero === $numero_aleatorio,
                "jugador_menor" => $numero < $numero_aleatorio,
                "jugador_mayor" => $numero > $numero_aleatorio,
                default => "apuesta inválida",
            };
        }


    ?>

    <h1  id="titulo_chofi_saca">CHOFI SACA</h1>

  
    <?php 
    
        if(isset($_POST["numero"]) && isset($_POST["apuesta"]))
        {
                $numero = (int)$_POST["numero"];
                $apuesta = $_POST["apuesta"];

        $num_ale = generar_aleatorio();
            
        echo 
            "<div id='contenedor_numero'>
   
                <input type='number' value = '$num_ale' required>;

            </div>";

        if(comprobar($numero, $num_ale, $apuesta))
            {
                
                echo "<h3 id='continuar'>PERFECTO, CONTINÚAS</h3>";

                echo "<div id='cont_form'>";
                echo generar_formulario(false, "chofo.php", "Continuar", "bot_cont");
                echo generar_formulario(true,  "chofi.php", "Volver atrás", "bot_atras");
                echo "</div>";

                
            }
        else 
            {
                echo "<h3>MUERTO</h3>";
                echo generar_formulario(true,  "chofo.php", "Continuar");
                echo generar_formulario(false,  "chofi.php", "Volver atrás");
            }
        }
    ?>

</body>
</html>