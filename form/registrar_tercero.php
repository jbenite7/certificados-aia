<?php
    session_start();
    if($_SESSION["usuario"]!="administrador")
    {
      ?>

      <script type="text/javascript">
          window.location="../index.php";
      </script>

    <?php
    }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <title>Registrar Tercero</title>
  </head>
  <body class="pt-5">
    <div class="container col-md-5 col-md-offset-5">
      <form class="formularios" action="../procesos/control.php?opc=13" method="post">
        <div class="form-group">
          <label for="nit">NIT</label>
          <div class="form-inline">
            <input type="number" name="nit"  placeholder="solo numeros" required>
          </div>

        </div>
        <div class="form-group">
          <label for="nombre">NOMBRE</label>
          <input class="form-control" type="text" name="nombre" maxlength="50" placeholder="solo letras" required>
        </div>
        <div>
          <a href="../form/menu_admin.php" class="btn btn-default"><i class="fa fa-home" aria-hidden="true"></i>&nbsp;INICIO</a>
          <button class="btn btn-success active" type="submit">GUARDAR</button>
          <button class="btn btn-primary acive" type="reset">CANCELAR</button>

        </div>

      </form>

    </div>
  </body>
  <footer>
  </footer>
</html>
