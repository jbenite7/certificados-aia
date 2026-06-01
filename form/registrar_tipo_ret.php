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
  <head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">

    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <title>Registrar Retención</title>
  </head>
  <body class="pt-5">
    <div class="container col-md-5 col-md-offset-5">
      <form class="formularios" action="../procesos/control.php?opc=17" method="post">
      <!--  <div class="form-group">
          <label for="codigo">CODIGO</label>
          <input class="form-control" type="number" name="codigo"  placeholder="solo numeros" required>
        </div>-->
        <div class="form-group">
          <label for="nombre">NOMBRE</label>
          <input class="form-control" type="text" name="nombre" maxlength="90" placeholder="solo letras"  required>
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
