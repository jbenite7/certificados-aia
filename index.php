<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <title>Login</title>
  </head>
  <body class="pt-5">
    <div class="container col-md-5 col-md-offset-5">
      <form class="formularios" action="procesos/control.php?opc=42" method="post">
        <div class="form-group">
          <label for="codigo">USUARIO</label>
          <input class="form-control" type="text" name="usuario"  required>
        </div>
        <div class="form-group">
          <label for="nombre">CONTRASEÑA</label>
          <input class="form-control" type="password" name="contrasena" maxlength="25" required>
        </div>
        <div>
                    <button class="btn btn-success active" type="submit">INGRESAR</button>
          <button class="btn btn-primary acive" type="reset">CANCELAR</button>
        </div>

      </form>

    </div>
  </body>
  <footer>
  </footer>
</html>
