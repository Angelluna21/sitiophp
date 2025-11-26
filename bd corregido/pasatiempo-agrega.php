<?php
require_once "Bd.php";
require_once "recuperaTexto.php";
require_once "validaNombre.php";

try {

 $nombre = recuperaTexto("nombre");
 $nombre = validaNombre($nombre);
 $pdo = Bd::pdo();
 $stmt = $pdo->prepare(
  "INSERT INTO PASATIEMPO (
    PAS_NOMBRE
   ) values (
    :PAS_NOMBRE
   )"
 );
 $stmt->execute([
  ":PAS_NOMBRE" => $nombre
 ]);

 header("location: index.php");
} catch (Exception $error) {

 $errorHtml =
  htmlentities($error->getMessage());
 require "error.php";
}
