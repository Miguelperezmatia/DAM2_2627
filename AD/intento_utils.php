<?php

    //  FORMULARIOS

    function generar_formulario_input_y_button(string $ruta_pagina, string $tipo_metodo, string $valor_label, string $type_input, string $name_input, string $valor_boton, string $valor_input="", string $pattern ="", bool $required = false, bool $read_only = false, bool $deshabilitado = false) : string
    {
        $at_required = $required ? "required" : "";
        $at_read_only = $read_only ? "readonly" : "";
        $at_disabled = $deshabilitado ? "disabled" : "";
        $at_pattern = $pattern ? "pattern='$pattern'" : "";

        return "<form action = '$ruta_pagina' method = '$tipo_metodo'>

                    <label>$valor_label</label>
                    <input name = '$name_input' type='$type_input' value = '$valor_input' $at_pattern $at_required $at_read_only>
                    <button type = 'submit' value= '$valor_boton' $at_disabled> $valor_boton</button>

                </form>";
    }

       function generar_formulario_input(string $ruta_pagina, string $tipo_metodo, string $valor_label, string $type_input, string $name_input, string $valor_input="", string $pattern ="", bool $required = false, bool $read_only = false) : string
    {
        $at_required = $required ? "required" : "";
        $at_read_only = $read_only ? "readonly" : "";
        $at_pattern = $pattern ? "pattern='$pattern'" : "";

        return "<form action = '$ruta_pagina' method = '$tipo_metodo'>

                    <label>$valor_label</label>
                    <input name = '$name_input' type='$type_input' value = '$valor_input' $at_pattern $at_required $at_read_only>

                </form>";
    }

    function generar_formulario_button(string $ruta_pagina, string $tipo_metodo, string $valor_boton, bool $deshabilitado = false) : string
    {
        $at_disabled = $deshabilitado ? "disabled" : "";

        return "<form action = '$ruta_pagina' method = '$tipo_metodo'>

                <button type = 'submit' value= '$valor_boton' $at_disabled> $valor_boton</button>

                </form>";
    }


    //  ENTRADA PRIMERA VEZ

    function entrar_primera_vez() : bool
    {
        return empty ($_POST);
    }



    //  GENERAR IMAGEN

    function generar_imagen(string $ruta_imagen, int $ancho = 500, int $alto = 300, string $descripcion = "") : string
    {
        return "<img src='$ruta_imagen' alt='$descripcion' width = '$ancho' height='$alto'>";
    }



?>

