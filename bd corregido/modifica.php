<!DOCTYPE html>
<html lang="es">

<head>

 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width">
 <title>Modificar - Base de datos</title>

</head>

<body>

 <form action="pasatiempo-modifica.php" method="post">

  <h1>Modificar</h1>

  <p><a href="index.php">Cancelar</a></p>

  <input name="id" type="hidden" value="<?= $idHtml ?>">

  <p>
   <label>
    Nombre *
    <input name="nombre" value="<?= $nombreHtml ?>">
   </label>
  </p>

  <p>* Obligatorio</p>

   <button type="submit">Guardar</button>
   <button type="submit" formaction="pasatiempo-elimina.php"
      onclick="
     if (!confirm('Confirma la eliminación')) {
      event.preventDefault()
     }">
    Eliminar
   </button>

 </form>

</body>

</html>