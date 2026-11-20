<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1 id="titulo_chofi">CHOFI</h1>
    <p id="parrafo">¿Te atreves  aretarme?</p>

    <form action="batalla1.php" method="post">

    <div id="bloque">
        <label>Tu número 1-3</label>
        <div id="input_boton_chofi">
            <input id="numero" type="number" name="numero" placeholder="1, 2 o 3" min="1" max="3" required>
            <input id="lucha" type="submit" value="¡A luchar!"></input>
        </div>
    </div>

    <div id="bloque2">
        <label>Tu apuesta</label>
        <div id="apuesta_chofi">
            <select name="apuesta">
                <option value="jugador_menor">Jugador menor</option>
                <option value="jugador_mayor">Jugador mayor</option>
                <option value="iguales">Iguales</option>
            </select>
        </div>
    </div>
    </form>
    
</body>
</html>