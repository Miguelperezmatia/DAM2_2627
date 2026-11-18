# Desarrollo de Mini Juego Web en PHP

Se pide desarrollar un mini juego web en PHP estructurado en dos ficheros (`juego.php` y `resultado.php`) que cumpla con los siguientes requisitos:

## 1. Fichero `juego.php` (Lógica principal)


* **Objetivo:** El juego consiste en adivinar un número secreto entre el 1 y el 5.
* **Inicialización de estado:** Al entrar por primera vez, el servidor debe inicializar dos variables de estado:
  * El número secreto generado de forma aleatoria (entre 1 y 5). *(Pista: piensa dónde debes guardarlo para que no cambie en cada envío de formulario).*
  * Los intentos restantes, que empezarán con un valor de 3.
* **Formulario:** Mediante un formulario con método `POST`, el usuario introducirá su número en un campo de texto (o número).
* **Persistencia de datos:** El formulario debe incluir campos ocultos (`hidden`) imprescindibles para que viajen de un envío a otro:
  * El número secreto actual.
  * Los intentos restantes.
* **Lógica de juego (al enviar el formulario):**
  * **Acierto:** Si el usuario acierta el número, debe redirigirse inmediatamente mediante `header()` a una página de victoria (`resultado.php?estado=ganado`), pasándole además el número de intentos que le sobraban por la URL (método `GET`).
  * **Fallo:** Si el usuario falla, los intentos restantes deben decrementarse en 1.
  * **Derrota:** Si tras fallar los intentos llegan a 0, el juego termina y debe redirigirse a la página de derrota (`resultado.php?estado=perdido`).
  * **Continuación:** Si falla pero aún le quedan intentos, la página se redibuja mostrando un mensaje de error (`"¡Fallaste, prueba otra vez!"`) junto con el número de intentos actualizados.

## 2. Fichero `resultado.php` (Pantalla final)

* **Recepción de parámetros:** Debe recoger mediante el método `GET` el estado del juego (`ganado` o `perdido`) y los datos adicionales que hayan viajado por la URL.
* **Mensaje final:** Mostrará un mensaje personalizado felicitando al ganador (indicando cuántos intentos le sobraron) o consolando al perdedor.
* **Reinicio:** Incluirá un botón o enlace para volver a jugar (`juego.php`).