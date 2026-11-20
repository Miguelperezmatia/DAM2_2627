<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 
    <h1 id="titulo_chofo">CHOFO</h1>
    <p id="p">Tienes dos apuestas para ganarme</p>

    <form action="batallafinal.php" method="post">

    <div id="bloque_label_boton_input">
        <label id=label_chofo>Tu número 1-10</label>
            <div id=bloque_boton_input>
                <input type="number" name="numero" placeholder="1...10" min="1" max="10" required>
                <input id="boton_chofo" type="submit" value="¡A luchar!"></input>
             </div>
    </div>

    <div class="apuesta_label">

        <label>Apuesta 1</label>
        
        <div class="apuesta_select">
            <select name="apuesta1">
                <option value="jugador_diferencia_1">Jugador a diferencia de 1</option>
                <option value="jugador_diferencia_2">Jugador a diferencia de 2</option>
                <option value="iguales">Iguales</option>
            </select>
        </div>
    </div>


    <div class="apuesta_label">

            <label>Apuesta 2</label>

            <div class="apuesta_select">
                <select name="apuesta2">
                    <option value="jugador_diferencia_1">Jugador a diferencia de 1</option>
                    <option value="jugador_diferencia_2">Jugador a diferencia de 2</option>
                    <option value="iguales">Iguales</option>
                </select>
            </div>
    </div>

    </form>

</body>
</html>