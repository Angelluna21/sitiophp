<?php
require_once "Bd.php";
require_once "recuperaIdEntero.php";

try {

 $id = recuperaIdEntero("id");

 $bd = Bd::pdo();
 $stmt = $bd->prepare(
  "DELETE FROM PASATIEMPO
    WHERE PAS_ID = :PAS_ID"
 );
 $stmt->execute([
  ":PAS_ID" => $id,
 ]);

 header("location: index.php");
} catch (Exception $error) {

 $errorHtml =
  htmlentities($error->getMessage());
 require "error.php";
}
