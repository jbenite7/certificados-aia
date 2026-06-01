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
    <title>Cargar Archivo</title>
  </head>
  <body class="pt-5">
   <div class="container col-md-5 col-md-offset-5">
      <form class="formularios" action="../procesos/control.php?opc=27" method="post" enctype="multipart/form-data">
        <div class="">
          <h2 class="text-center">IMPORTACIÓN DE RETENCIÓN</h2>
        </div>
        <div class="form-group">
          <label for="empresa">EMPRESA RETENEDORA</label>
          <select class="empresa" name="empresa">
             <?php foreach ($list_empresa as $emp): ?>
               <option value="<?php echo ($emp[0]);  ?>"><?php echo ($emp[1]) ?></option>
             <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="empresa">TIPO DE RETENCIÓN</label>
          <select class="tipo" name="tipo">
            <?php foreach ($list_ret as $ret): ?>
              <option value="<?php echo ($ret[0]);  ?>"><?php echo ($ret[1]) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="empresa">CIUDAD DE RETENCIÓN</label>
          <select class="ciudad" name="ciudad">
            <?php foreach ($list_ciudad as $ciu): ?>
              <option value="<?php echo ($ciu[0]);  ?>"><?php echo ($ciu[1]) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="empresa">INICIO DE RETENCIÓN</label required>
           <input type="date" name="inicio" value="">
        </div>
        <div class="form-group">
          <label for="empresa">FIN DE RETENCIÓN</label required>
           <input type="date" name="fin" value="">
        </div>
        <div class="form-group">
          <label for="empresa">FECHA DE EMISIÓN</label>
           <input type="date" name="emision" value="" required>
        </div>
        <div class="form-group">
          <label for="archivo">ARCHIVO</label>
          <input class="form-control" type="file" name="archivo" id="archivo" required>
        </div>
        <div>
          <a href="../form/menu_admin.php" class="btn btn-default"><i class="fa fa-home" aria-hidden="true"></i>&nbsp;INICIO</a>
          <button class="btn btn-success active" type="submit">CARGAR</button>
          <button class="btn btn-primary acive" type="reset">CANCELAR</button>
        </div>

      </form>

    </div>
  </body>
  <footer>
  </footer>
</html>
