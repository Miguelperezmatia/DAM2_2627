<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chuleta Input Number</title>
</head>
<body>

    <!--
        El atributo type="number" crea un campo diseñado exclusivamente para valores numéricos.
        A diferencia de type="text", NO usa "pattern" (regex), sino sus propios atributos matemáticos:

        min="n"      Establece el valor numérico más bajo permitido.
                     También bloquea las flechas del navegador para que no bajen de ese número.

        max="n"      Establece el valor numérico más alto permitido.
                     Bloquea las flechas para que no suban de ese número.

        step="n"     Define los saltos o intervalos válidos (por defecto es 1, solo enteros).
                     - step="1"    -> Solo enteros (1, 2, 3...)
                     - step="0.01" -> Permite hasta 2 decimales (ideal para dinero)
                     - step="5"    -> Múltiplos de 5 (0, 5, 10, 15...)
                     - step="any"  -> Permite cualquier número con todos los decimales que quieras.

        required     Obliga a que el campo no se envíe vacío. (Imprescindible junto a min/max).

        value="n"    Define un número inicial por defecto dentro de la caja.

        readonly     Muestra el número pero impide que el usuario lo modifique.
    -->

    Un número entero del 1 al 3 (tu juego):
    
        <input type="number" name="numero" min="1" max="3" step="1" placeholder="1, 2 o 3" required>


    Edad permitida (mayores de edad hasta 120 años):
    
        <input type="number" name="edad" min="18" max="120" required>


    Precio o dinero (permite hasta 2 decimales):
    
        <input type="number" name="precio" min="0" step="0.01" placeholder="0.00">


    Cantidad en paquetes de 10 en 10 (múltiplos):
    
        <input type="number" name="lote" min="10" max="100" step="10" value="10">


    Temperatura (permite números negativos y cualquier decimal):
    
        <input type="number" name="temperatura" min="-50" max="60" step="any">

</body>
</html>