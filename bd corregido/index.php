<?php
require_once "Bd.php";

try {

 $bd = Bd::pdo();
 $stmt = $bd->prepare(
  "SELECT PAS_ID, PAS_NOMBRE
    FROM PASATIEMPO
    ORDER BY PAS_NOMBRE"
 );
 $stmt->execute();
 $lista =
  $stmt->fetchAll(PDO::FETCH_ASSOC);

 $render = "";
 foreach ($lista as $modelo) {
  $encodeId =
   urlencode($modelo["PAS_ID"]);
  $id = htmlentities($encodeId);
  $nombre =
   htmlentities($modelo["PAS_NOMBRE"]);
  $render .=
   "<li>
     <p>
      <a href='pasatiempo-busca.php?id=$id'>$nombre</a>
     </p>
    </li>";
 }

 require "lista.php";
} catch (Exception $error) {

 $errorHtml =
  htmlentities($error->getMessage());
 require "error.php";
}