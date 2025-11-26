<?php
require_once "Bd.php";
require_once "recuperaIdEntero.php";

try {

 $id = recuperaIdEntero("id");

 $bd = Bd::pdo();
 $stmt = $bd->prepare(
  "SELECT * FROM PASATIEMPO
   WHERE PAS_ID = :PAS_ID"
 );
 $stmt->execute([
  ":PAS_ID" => $id
 ]);
 $modelo =
  $stmt->fetch(PDO::FETCH_ASSOC);

 if ($modelo === false)
  throw new Error(
   "Pasatiempo no encontrado.",
  );

 $idHtml = htmlentities($id);
 $nombreHtml =
  htmlentities($modelo["PAS_NOMBRE"]);

 require "modifica.php";
} catch (Exception $error) {

 $errorHtml =
  htmlentities($error->getMessage());
 require "error.php";
}
