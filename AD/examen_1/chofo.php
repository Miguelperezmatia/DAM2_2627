<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 
    <h1>CHOFO</h1>
    <p>Tienes dos apuestas para ganarme</p>

    <form action="batallafinal.php" method="post">

        <label>Tu número 1-10</label>
        <input type="number" name="numero" placeholder="1...10" min="1" max="10" required>
        <input type="submit" value="¡A luchar!"></input>

        <label>Apuesta 1</label>
        <select name="apuesta1">
            <option value="jugador_diferencia_1">Jugador a diferencia de 1</option>
            <option value="jugador_diferencia_2">Jugador a diferencia de 2</option>
            <option value="iguales">Iguales</option>
        </select>

        <label>Apuesta 2</label>
        <select name="apuesta2">
            <option value="jugador_diferencia_1">Jugador a diferencia de 1</option>
            <option value="jugador_diferencia_2">Jugador a diferencia de 2</option>
            <option value="iguales">Iguales</option>
        </select>
    </form>
</body>
</html>