<?php session_start();
    if($_SESSION["usuario"]!="administrador")
    {
      header("location:../index.php");
    }
 ?>
<!DOCTYPE html>
<html>
  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

    <!--CSS-->
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/buttons.bootstrap.min.css">

    <!--js-->
    <script type="text/javascript" src="../js/jquery-3.3.1.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../js/jquery.dataTables.js"></script>
    <script type="text/javascript" src="../js/dataTables.bootstrap4.min.js"></script>

    <title>MENÚ</title>

  </head>
  <body>

    <nav class="navbar navbar-expand-md bg-success navbar-dark justify-content-center">
       <ul class="navbar-nav">

           <a class="navbar-brand" href="#">ADMINISTRACIÓN</a>

         <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">TERCERO</a>
            <div class="dropdown-menu">
              <a class="dropdown-item" href="registrar_tercero.php">AGREGAR</a>
              <a class="dropdown-item" href="crud_tercero.php">BUSCAR</a>
            </div>
        </li>

        <li class="nav-item dropdown">
         <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">CIUDAD</a>
           <div class="dropdown-menu">
             <a class="dropdown-item" href="registrar_ciudad.php">AGREGAR</a>
             <a class="dropdown-item" href="crud_ciudad.php">BUSCAR</a>
           </div>
       </li>

       <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">DEPARTAMENTO</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="registrar_depto.php">AGREGAR</a>
            <a class="dropdown-item" href="crud_depto.php">BUSCAR</a>
          </div>
      </li>

      <li class="nav-item dropdown">
       <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">EMPRESA</a>
         <div class="dropdown-menu">
           <a class="dropdown-item" href="../procesos/control.php?opc=21">AGREGAR</a>
           <a class="dropdown-item" href="../procesos/control.php?opc=26">BUSCAR</a>
           <a class="dropdown-item" href="../procesos/control.php?opc=36">ACTUALIZAR LOGO</a>
         </div>
     </li>

  <!--   <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">CONCEPTO</a>
        <div class="dropdown-menu">
          <a class="dropdown-item" href="registrar_concepto.php">AGREGAR</a>
          <a class="dropdown-item" href="crud_concepto.php">BUSCAR</a>
        </div>
    </li> -->

    <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">TIPOS DE RETENCIÓN</a>
       <div class="dropdown-menu">
         <a class="dropdown-item" href="registrar_tipo_ret.php">AGREGAR</a>
         <a class="dropdown-item" href="crud_tipo_ret.php">BUSCAR</a>
       </div>
   </li>

    <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">IMPORTACIÓN</a>
       <div class="dropdown-menu">
         <a class="dropdown-item" href="../procesos/control.php?opc=43">IMPORTAR</a>
         <a class="dropdown-item" href="../procesos/control.php?opc=29">BUSCAR</a>
       </div>
   </li>

   <li class="nav-var">
    <a class="nav-link" href="../procesos/control.php?opc=33" target="_blank">CERTIFICADOS</a>

  </li>

  <li class="nav-item dropdown">
   <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">USUARIOS</a>
     <div class="dropdown-menu">
       <a class="dropdown-item" href="registrar_usuario.php">AGREGAR</a>
       <a class="dropdown-item" href="crud_usuario.php">BUSCAR</a>
     </div>
  </li>

  <li class="nav-var">
   <a id="btnsalir" class="nav-link" href="../procesos/control.php?opc=44">SALIR</a>

 </li>

       </ul>
    </nav>



  </body>
</html>
