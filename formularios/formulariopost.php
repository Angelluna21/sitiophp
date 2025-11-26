<!DOCTYPE html>
<html lang="es">

<head>
 <meta charset="UTF-8">
 <meta name="viewport"
  content="width=device-width">
 <title>
  Formulario POST - Formularios
 </title>
</head>

<body>

 <?php require "navegacion.php" ?>

 <form action="procesapost.php"
  method="post">

  <main>

   <h1>Formulario POST</h1>

   <p>
    <label>
     Nombre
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