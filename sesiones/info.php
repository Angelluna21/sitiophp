<?php
session_start();
if(!isset($_SESSION["x"]))
 return;
$xHtml =
 htmlentities($_SESSION["x"]);
?><!DOCTYPE html>
<html lang="es">

<head>
 <meta charset="UTF-8">
 <meta name="viewport"
  content="width=device-width">
 <title>
  Info - Ses
 </title>
</head>

<body>

 <?php require "navegacion.php" ?>

  <main>

   <h1>Info</h1>

   <p><?= $xHtml ?></p>
   <p>For your eyes only.</p>

  </main>

</body>

</html>