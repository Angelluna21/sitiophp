<?php
try {

 if (!isset($_POST["apodo"]))
  throw new Exception(
   "apodo no viene en la solicitud",
   1
  );

 $apodo = trim($_POST["apodo"]);

 if ($apodo === "")
  throw new Exception(
   "apodo no puede estar eh blanco",
   2
  );

 $resultado = "Hola $apodo";
 $resultadoHtml =
  htmlentities($resultado);

 require "ok.php";
} catch (Exception $error) {
 
 $errorHtml =
  htmlentities($error->getMessage());
 require "error.php";
}
