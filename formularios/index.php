<!DOCTYPE html>
<html lang="es">

<head>
 <meta charset="UTF-8">
 <meta name="viewport"
  content="width=device-width">
 <title>
  Formulario GET - Formularios
 </title>
</head>

<body>

 <?php require "navegacion.php" ?>

 <form action="procesaget.php"
  method="get">

  <main>

   <h1>Formulario GET</h1>

   <p>
    <label>
     Nombre
     <!--
     name="apodo"
      Los datos capturados en este
      elemento, se reciben en el
      servidor con el parámetro
      "apodo". -->
     <input type="text"
      name="apodo">
    </label>
   </p>

   <p>
    <button type="submit">
     Procesar
    </button>
   </p>

  </main>

 </form>

</body>

</html>