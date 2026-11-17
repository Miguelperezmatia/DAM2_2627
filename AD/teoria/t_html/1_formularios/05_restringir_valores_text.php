<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <!--
        El atributo pattern se utiliza dentro de la etiqueta <input> para definir una regla que el texto 
        introducido debe cumplir antes de que el formulario pueda ser enviado. 
        
        Funciona mediante Expresiones Regulares (Regex)

        ()          Agrupan valores 
                    Para agrupar dos dígitos o más y tratarlos como un número exacto e indivisible       

        [a-z]:      Permite cualquier letra minúscula. 
                    Se pueden combinar rangos, ej. [a-zA-Z] para mayúsculas y minúsculas.

        [0-9]:      Permite cualquier número del 0 al 9.

        {n}:        Exige una cantidad exacta de caracteres. 
                    Ejemplo: [0-9]{4} obliga a escribir exactamente 4 números.

        {min,max}:  Establece un rango de longitud. Ejemplo: 
                    [a-z]{3,15} exige entre 3 y 15 letras.

        +:          Indica que el elemento anterior debe aparecer 1 o más veces. 
                    Ejemplo: [a-zA-Z]+ permite una palabra de cualquier longitud siempre que sean letras.

        *:          Significa "cero o más veces". 
                    Indica que el elemento anterior es opcional, pero si aparece, puede repetirse sin límite.
                    Ejemplo: [a-z]* permite dejar el campo vacío, escribir una sola letra ("a"), o escribir una cadena infinita ("abecedario").

        ?           Significa "cero o una vez". 
                    Indica que el elemento anterior es estrictamente opcional, pero si el usuario decide incluirlo, solo puede aparecer una única vez.
                    Ejemplo: [A-Z]? permite dejar el campo vacío o escribir una sola letra mayúscula.
    -->

    Un número del 1 al 10

        <input type="text" pattern="([1-9]|10)" title="Solo se permiten números del 1 al 10">


    Solo letras (nombres): 

        <input type="text" pattern="[a-zA-Z\s]+" title="Solo se permiten letras y espacios">


    DNI español (8 números y 1 letra mayúscula): 

        <input type="text" pattern="[0-9]{8}[A-Z]" title="Debe contener 8 números y una letra mayúscula">


    Número de teléfono de 9 cifras: 
        
        <input type="text" pattern="[0-9]{9}" title="Introduce exactamente 9 dígitos">


    Código PIN exacto (ej. 1, 2 o 3):
    
        <input type="text" pattern="[1-3]" title="Solo se admite 1, 2 o 3">


    Teléfono con prefijo opcional:

        <input type="text" pattern="(\+[0-9]{2,3})?[0-9]{9}">

</body>
</html>