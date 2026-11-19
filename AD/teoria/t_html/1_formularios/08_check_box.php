<!-- 
    Cuando marcas la casilla, el navegador envía el campo:

        $_POST["3d"] = "si";



    Si no se marca la casilla, debemos comprobarlo de esta forma:

        $tresd = isset($_POST["3d"]) ? $_POST["3d"] : "no";

-->

<input type="checkbox" name="3d" value="si">

