<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>CARA O CRUZ 2.0</h1>

    <?php 

        function generar_formulario($pot, $moneda_aleatoria)
        {

            $valor_minimo = 0;

        return
            "<form action='cara_cruz.php' method='post'>

                <div>
                    <div>
                        <label>MONEDA</label>
                    </div>
                        <input type='text' name='moneda' value='$moneda_aleatoria'></input>
                </div>

                <div>
                    <div>
                        <label>POSTURA</label>
                    </div>
                    <input type='submit' value='Apostar'>

                    <label>Dinero</label>
                    <input type='number' name='dinero' min= $valor_minimo></input>

                    <label>Cara</label>
                    <input type='checkbox' name='cara'>


                    <label>Cruz</label>
                    <input type='checkbox' name='cruz'>

                </div>

                <div>
                    <div>
                        <label>POT</label>
                    </div>
                            
                        <p>$pot</p>;
                        <input type='hidden' name='pot' value= $pot >
                        <input type='submit' value='Reiniciar' name='reinicio'></input>
                </div>

        </form>";
        }


        
            
        function generar_formulario_primera_vez()
        {

        return
            "<form action='cara_cruz.php' method='post'>

                <div>
                    <div>
                        <label>MONEDA</label>
                    </div>
                        <input type='text' name='moneda'></input>
                </div>

                <div>
                    <div>
                        <label>POSTURA</label>
                    </div>
                    <input type='submit' value='Apostar'>

                    <label>Dinero</label>
                    <input type='number' name='dinero'></input>

                    <label>Cara</label>
                    <input type='checkbox' name='cara'>


                    <label>Cruz</label>
                    <input type='checkbox' name='cruz'>

                </div>

                <div>
                    <div>
                        <label>POT</label>
                    </div>
                        <input type='hidden' name='pot'>
                        <input type='submit' value='Reiniciar' name='reinicio'></input>
                </div>

        </form>";
        }
    
        function generar_cara_cruz_aleatorio() : string
        {
            $aleatorio = rand(1,2);

            if($aleatorio === 1)
                return "CARA";

            return "CRUZ";

        }


        function comprobar_elegido_algo_checkbox($cara, $cruz) : bool
        {
            
             if($cara === 'on')
                return true;

            if($cruz === 'on')
                return true;

            return false;
        }

        function comprobar_cara_cruz($cara, $cruz, $moneda_aleatoria)
        {
            if($cara === $moneda_aleatoria)
                return true;

            if($cruz === $moneda_aleatoria)
                return true;

            return false;
        }


    ?>

    <?php 

        if(empty($_POST))
            {

                echo generar_formulario_primera_vez();

            }
        else
            {
                var_export($_POST);
                if(isset($_POST["reinicio"]))
                    $pot = 100;


                $cara = isset($_POST["cara"]) ? $_POST["cara"] : "";
                $cruz = isset($_POST["cruz"]) ? $_POST["cruz"] : "";
                $dinero = $_POST["dinero"];

                $moneda_aleatoria = generar_cara_cruz_aleatorio();

                if(!comprobar_elegido_algo_checkbox($cara, $cruz));
                    $moneda_aleatoria = "";

                $ser_cara = comprobar_cara_cruz($cara, $cruz, $moneda_aleatoria);

                if($ser_cara)
                        $pot += (int)$_POST["dinero"];
                else 
                        $pot -= (int)$_POST["dinero"];
                    
                echo generar_formulario($pot, $moneda_aleatoria);

            }
            
    ?>

    

</body>
</html>