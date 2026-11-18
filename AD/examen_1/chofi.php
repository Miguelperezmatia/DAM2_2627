<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>CHOFI</h1>
    <p>¿Te atreves  aretarme?</p>

    <form action="batalla1.php" method="post">

        <label>Tu número 1-3</label>
        <input type="number" name="numero" placeholder="1, 2 o 3" min="1" max="3" required>
        <input type="submit" value="¡A luchar!"></input>
        <label>Tu apuesta</label>
        <select name="apuesta">
            <option value="jugador_menor">Jugador menor</option>
            <option value="jugador_mayor">Jugador mayor</option>
            <option value="iguales">Iguales</option>
        </select>
    </form>
    
</body>
</html>