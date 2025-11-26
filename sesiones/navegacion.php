<nav>

 <p>

  <?php if (!isset($_SESSION["x"])) { ?>

   <a href="index.php">
    Inicio
   </a>

  <?php } else { ?>

   <a href="info.php">
    Info
   </a>

   <a href="cerrar.php">
    Cerrar
   </a>

  <?php } ?>

 </p>

</nav>