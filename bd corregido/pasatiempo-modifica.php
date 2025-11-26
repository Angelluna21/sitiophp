<?php
require_once "Bd.php";
require_once "recuperaIdEntero.php";
require_once "recuperaTexto.php";
require_once "validaNombre.php";

try {

 $id = recuperaIdEntero("id");
 $nombre = recuperaTexto("nombre");

 $nombre = validaNombre($nombre);

 $bd = Bd::pdo();
 $stmt = $bd->prepare(
  "UPDATE PASATIEMPO
    SET PAS_NOMBRE = :PAS_NOMBRE
    WHERE PAS_ID = :PAS_ID"
 );
 $stmt->execute([
  ":PAS_NOMBRE" => $nombre,
  ":PAS_ID" => $id,
 ]);

 header("location: index.php");
} catch (Exception $error) {

 $errorHtml =
  htmlentities($error->getMessage());
 require "error.php";
}
