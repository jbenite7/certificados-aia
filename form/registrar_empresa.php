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
    <title>Registrar Empresa</title>
  </head>
  <body class="pt-5">
    <div class="container col-md-5 col-md-offset-5">
      <form class="formularios" action="../procesos/control.php?opc=22" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="codigo">CODIGO</label>
          <input class="form-control" type="text" name="codigo"  placeholder="solo numeros" required>
        </div>

        <div class="form-group">
          <label for="nit">NIT</label>
          <div class="form-inline">
            <input type="number" name="nit"  placeholder="solo numeros" required>-<input type="number" name="digito">
          </div>
        </div>

        <div class="form-group">
          <label for="nombre">NOMBRE</label>
          <input class="form-control" type="text" name="nombre" maxlength="90" placeholder="solo letras" required>
        </div>

        <div class="form-group">
          <label for="direccion">DIRECCIÓN</label>
          <input class="form-control" type="text" name="direccion"  placeholder="solo letras" max="50" required>
        </div>

        <div class="form-group">
          <label for="codigo">MUNICIPIO</label>
          <select class="form-control" name="municipio" id="municipio">
            <?php
              foreach ($list_ciudad as $ciu) {
            ?>
                <option value="<?php echo ($ciu[0]); ?>"><?php echo ($ciu[1]); ?></option>
            <?php
              }
             ?>
          </select>
        </div>

        <div class="form-group">
          <label for="codigo">DEPARTAMENTO</label>
          <select class="form-control" name="departamento" id="departamento">
            <?php
              foreach ($list_depto as $dep) {
            ?>
                <option value="<?php echo $dep[0] ?>"><?php echo $dep[1] ?></option>
            <?php
              }
             ?>
          </select>
        </div>

        <div class="form-group">
          <label for="logo">LOGO</label>
          <input class="form-control" type="file" name="logo" size="204800" required>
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
