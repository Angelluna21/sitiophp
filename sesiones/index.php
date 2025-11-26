<?php
session_start();
if(isset($_SESSION["x"])) {
 header("location: info.php");
 return;
}
?><!DOCTYPE html>
<html lang="es">

<head>
 <meta charset="UTF-8">
 <meta name="viewport"
  content="width=device-width">
 <title>
  Inicio - Ses
 </title>
</head>

<body>

 <?php require "navegacion.php" ?>

 <form action="procesainicio.php"
  method="post">

  <main>

   <h1>Inicio</h1>

   <p>
    <label>
     <!--
     Usa estos nombres para evitar
     que los navegadores bloqueen
     tu página. -->
     Cue
     <input type="text" name="cue">
    </label>
   </p>

   <p>
    <label>
     <!--
     Usa estos nombres para evitar
     que los navegadores bloqueen
     tu página. -->
     Matc
     <input type="password"
      name="matc">
    </label>
   </p>

   <p>
    <button type="submit">
     Enviar
    </button>
   </p>

  </main>

 </form>

</body>

</html>