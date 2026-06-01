<?php
if(isset($_GET["opc"]))
{
  $opcion=$_GET["opc"];
}
else{
  $opcion=$_POST["opcion"];
}
switch ($opcion)
 {

  //Guardar ciudad
    case 1:
       //importamos el archivo con la clase
       require 'class_ciudad.php';
       //se llama metodo guardar de la clase ciudad
       $ciudad=new ciudad();
       $ciudad->guardar($_POST["codigo"],$_POST["nombre"]);
      // ciudad::guardar($_POST["codigo"],$_POST["nombre"]);
       exit();
    break;

    case 2:
    //importamos el archivo con la clase
    require 'class_ciudad.php';
    //se llama metodo guardar de la clase ciudad
    $ciudad=new ciudad();
       $ciudad->listar();
    //ciudad::listar();
    exit();
    break;

    case 3:
    //inportamos el archivo con la clase
    require 'class_ciudad.php';
    //se llama metodo actualizar de la clase ciudad
    $ciudad=new ciudad();
    $ciudad->actualizar($_POST["codigo"],$_POST["nombre"]);
    //ciudad::actualizar($_POST["codigo"],$_POST["nombre"]);
    exit();
    break;

    case 4:
    //inportamos el archivo con la clase
    require 'class_ciudad.php';
    $ciudad=new ciudad();
    $ciudad->eliminar($_POST["codigo"]);
    //se llama metodo actualizar de la clase ciudad
    //ciudad::eliminar($_POST["codigo"]);
    exit();
    break;

    case 5:
     require 'class_depto.php';
     $depto=new depto();
     $depto->listar();
     //depto::listar();
    exit();
    break;

    case 6:
     require 'class_depto.php';
     $depto=new depto();
     $depto->guardar($_POST["codigo"],$_POST["nombre"]);
     //depto::guardar($_POST["codigo"],$_POST["nombre"]);
    exit();
    break;

    case 7:
     require 'class_depto.php';
        $depto=new depto();
     $depto->actualizar($_POST["codigo"],$_POST["nombre"]);
    // depto::actualizar($_POST["codigo"],$_POST["nombre"]);
    exit();
    break;

    case 8:
     require 'class_depto.php';
        $depto=new depto();
     $depto->eliminar($_POST["codigo"]);
     //depto::eliminar($_POST["codigo"]);
    exit();
    break;

    case 9:
     require 'class_concepto.php';
     $concepto=new concepto();
     $concepto->guardar($_POST["nombre"]);
    // concepto::guardar($_POST["nombre"]);
    exit();
    break;

    case 10:
     require  'class_concepto.php';
        $concepto=new concepto();
     $concepto->actualizar($_POST["codigo"],$_POST["nombre"]);
     //concepto::actualizar($_POST["codigo"],$_POST["nombre"]);
    exit();
    break;

    case 11:
     require 'class_concepto.php';
         $concepto=new concepto();
     $concepto->eliminar($_POST["codigo"]);
    // concepto::eliminar($_POST["codigo"]);
    exit();
    break;

    case 12:
     require 'class_concepto.php';
       $concepto=new concepto();
     $concepto->listar();
     //concepto::listar();
    exit();
    break;

    case 13:
    require 'class_tercero.php';
    $tercero=new tercero();
    $tercero->guardar($_POST["nit"],$_POST["nombre"],$_POST["digito"]);
    //tercero::guardar($_POST["nit"],$_POST["nombre"],$_POST["digito"]);
    exit();
    break;

    case 14:
    require 'class_tercero.php';
    $tercero=new tercero();
    $tercero->listar();
    //tercero::listar();
    exit();
    break;

    case 15:
    require 'class_tercero.php';
    $tercero=new tercero();
    $tercero->actualizar($_POST["nit"],$_POST["nombre"],$_POST["digito"]);
   // tercero::actualizar($_POST["nit"],$_POST["nombre"],$_POST["digito"]);
    exit();
    break;

    case 16:
    require 'class_tercero.php';
     $tercero=new tercero();
    $tercero->eliminar($_POST["nit"]);

   // tercero::eliminar($_POST["nit"]);
    exit();
    break;

    case 17:
     require 'class_tipo_ret.php';
     $tiporet=new tipo_ret();
     $tiporet->guardar($_POST["nombre"]);
    // tipo_ret::guardar($_POST["nombre"]);
    exit();
    break;

    case 18:
     require  'class_tipo_ret.php';
       $tiporet=new tipo_ret();
     $tiporet->actualizar($_POST["codigo"],$_POST["nombre"]);
     //tipo_ret::actualizar($_POST["codigo"],$_POST["nombre"]);
    exit();
    break;

    case 19:
     require 'class_tipo_ret.php';
        $tiporet=new tipo_ret();
     $tiporet->eliminar($_POST["codigo"]);
     //tipo_ret::eliminar($_POST["codigo"]);
    exit();
    break;

    case 20:
     require 'class_tipo_ret.php';
     $tiporet=new tipo_ret();
     $tiporet->listar();
    // tipo_ret::listar();
    exit();
    break;

    case 21:
    require 'class_ciudad.php';
    $ciudad=new ciudad();
    $list_ciudad=$ciudad->listar_ciudad();
    //$list_ciudad=ciudad::listar_ciudad();

    require 'class_depto.php';
    $depto=new depto();
    $list_depto=$depto->listar_depto();
    //$list_depto=depto::listar_depto();
    require '../form/registrar_empresa.php';

    exit();
    break;

    case 22:
    require 'class_empresa.php';
    $empresa=new empresa();
    $empresa->guardar($_POST["codigo"],$_POST["nit"],$_POST["digito"],$_POST["nombre"],$_POST["direccion"],$_POST["municipio"],$_POST["departamento"],$_FILES["logo"]);
   // empresa::guardar($_POST["codigo"],$_POST["nit"],$_POST["digito"],$_POST["nombre"],$_POST["direccion"],$_POST["municipio"],$_POST["departamento"],$_FILES["logo"]);
    exit();
    break;

    case 23:
    require 'class_empresa.php';
    $empresa=new empresa();
    $empresa->listar();
    //empresa::listar();
    exit();
    break;

    case 24:
    require 'class_empresa.php';
     $empresa=new empresa();
    $empresa->actualizar($_POST["codigo"],$_POST["nit"],$_POST["digito"],$_POST["nombre"],$_POST["direccion"],$_POST["municipio"],$_POST["departamento"]);
  //  empresa::actualizar($_POST["codigo"],$_POST["nit"],$_POST["digito"],$_POST["nombre"],$_POST["direccion"],$_POST["municipio"],$_POST["departamento"]);
    exit();
    break;

    case 25:
    require 'class_empresa.php';
    $empresa=new empresa();
    $empresa->eliminar($_POST["nit"]);
    //empresa::eliminar($_POST["nit"]);
    exit();
    break;

    case 26:
    require 'class_ciudad.php';
    $ciudad=new ciudad();
    $list_ciudad=$ciudad->listar_ciudad();
   // $list_ciudad=ciudad::listar_ciudad();

    require 'class_depto.php';
    $depto=new depto();
    $list_depto=$depto->listar_depto();
   // $list_depto=depto::listar_depto();
    require '../form/crud_empresa.php';
    exit();
    break;

    case 27:
    require 'class_importacion.php';
    $importar=new importacion();
    $importar->cargar($_FILES["archivo"],$_POST['empresa'],$_POST['tipo'],$_POST['ciudad'],$_POST['inicio'],$_POST['fin'],$_POST['emision']);
    //importacion::cargar($_FILES["archivo"],$_POST['empresa'],$_POST['tipo'],$_POST['ciudad'],$_POST['inicio'],$_POST['fin'],$_POST['emision']);
    exit();
    break;


    case 28:
    require 'class_importacion.php';
     $importar=new importacion();
    $importar->listar();
    //importacion::listar();
    exit();
    break;

    case 29:

      require 'class_ciudad.php';
      $ciudad=new ciudad();
      $list_ciudad=$ciudad->listar_ciudad();
       //$list_ciudad=ciudad::listar_ciudad();

      require 'class_empresa.php';
      $empresa=new empresa();
       $list_empresa=$empresa->listar_empresa();
     // $list_empresa=empresa::listar_empresa();

      require 'class_tipo_ret.php';
      $tiporet=new tipo_ret();
      $list_ret=$tiporet->listar_tiporet();
     // $list_ret=tipo_ret::listar_tiporet();

      require '../form/crud_importacion.php';

    exit();
    break;

     case 30:
      require 'class_importacion.php';
      $importar=new importacion();
      $importar->eliminar($_POST["codigo"]);
      //importacion::eliminar($_POST["codigo"]);
       exit();
     break;

     case 31:
      require 'class_importacion.php';
      importacion::eliminarcarga($_POST["codigo"]);
       exit();
     break;

     case 32:
      require 'class_importacion.php';
       $importar=new importacion();
      $importar->actualizar($_POST["codigo"],$_POST["tercero"],$_POST["empresa"],$_POST["concepto"],$_POST["ciudad"],$_POST["base"],$_POST["valor"],$_POST["porcentaje"],$_POST["inicio"],$_POST["fin"],$_POST["tipo"],$_POST["emision"],$_POST["iva"]);
      //importacion::actualizar($_POST["codigo"],$_POST["tercero"],$_POST["empresa"],$_POST["concepto"],$_POST["ciudad"],$_POST["base"],$_POST["valor"],$_POST["porcentaje"],$_POST["inicio"],$_POST["fin"],$_POST["tipo"],$_POST["emision"],$_POST["iva"]);
       exit();
     break;

     case 33:

     require 'class_empresa.php';
     $empresa=new empresa();
     $list_empresa=$empresa->listar_empresa();
     //$list_empresa=empresa::listar_empresa();

       require 'class_tipo_ret.php';
       $tiporet=new tipo_ret();
       $list_ret=$tiporet->listar_tiporet();
      // $list_ret=tipo_ret::listar_tiporet();

       require '../form/generar_retencion_tercero.php';

     exit();
     break;

     case 34:
       require 'class_certificado.php';
        $certificado=new certificado();
         $certificado->archivos($_POST["nit"],$_POST["cia"],$_POST["tipo"],$_POST["fecha"]);
        //certificado::archivos($_POST["nit"],$_POST["cia"],$_POST["tipo"],$_POST["fecha"]);

     exit();
     break;

     case 35:
        require 'class_certificado.php';
        $certificado=new certificado();
         $certificado->generar_archivo($_POST["archivo"]);
      // certificado::generar_archivo($_POST["archivo"]);
     exit();
     break;

     case 36:
     require 'class_empresa.php';
      $empresa=new empresa();
       $list_empresa=$empresa->listar_empresa();
    // $list_empresa=empresa::listar_empresa();
     require '../form/act_logo.php';
     exit();
     break;

     case 37:
     require 'class_empresa.php';
     $empresa=new empresa();
     $empresa->actualizar_logo($_POST["cia"],$_FILES["logo"]);
     //empresa::actualizar_logo($_POST["cia"],$_FILES["logo"]);
     exit();
     break;

     case 38:
     require 'class_usuario.php';
     $usuario=new usuario();
     $usuario->guardar($_POST["usuario"],$_POST["contrasena"],$_POST["perfil"]);
     //usuario::guardar($_POST["usuario"],$_POST["contrasena"],$_POST["perfil"]);
     exit();
     break;

     case 39:
     require 'class_usuario.php';
     $usuario=new usuario();
     $usuario->listar();
     //usuario::listar();
     exit();
     break;

     case 40:
     require 'class_usuario.php';
     $usuario=new usuario();
     $usuario->actualizar($_POST["usuario"],$_POST["contrasena"],$_POST["perfil"]);
     //usuario::actualizar($_POST["usuario"],$_POST["contrasena"],$_POST["perfil"]);
     exit();
     break;

     case 41:
     require 'class_usuario.php';
     $usuario=new usuario();
     $usuario->eliminar($_POST["usuario"]);
     //usuario::eliminar($_POST["usuario"]);
     exit();
     break;

     case 42:

      $user=$_POST["usuario"];
      $contra=$_POST["contrasena"];
     

     require 'class_usuario.php';
     $usuario=new usuario();
     $usuario->login($_POST["usuario"],$_POST["contrasena"]);
     //usuario::login($_POST["usuario"],$_POST["contrasena"]);
     session_start();
     if($_SESSION["usuario"]=="usuario")
     {


       require 'class_empresa.php';
       $empresa=new empresa();
       $list_empresa=$empresa->listar_empresa();

      // $list_empresa=empresa::listar_empresa();

         require 'class_tipo_ret.php';
         $tiporet=new tipo_ret();
         $list_ret=$tiporet -> listar_tiporet();
       //  $list_ret=tipo_ret::listar_tiporet();

         require '../form/generar_retencion_tercero.php';

     }
     else {

      echo "<script type='text/javascript'>alert('$user-$contra');</script>";
       ?>

       <script type="text/javascript">
         window.location="../form/menu_admin.php";
       </script>

      <?php
     }
     exit();
     break;
     
     case 43:

     require 'class_empresa.php';
     $empresa=new empresa();
     $list_empresa=$empresa->listar_empresa();
     //$list_empresa=empresa::listar_empresa();

       require 'class_tipo_ret.php';
       $tiporet=new tipo_ret();
       $list_ret=$tiporet->listar_tiporet();
       //$list_ret=tipo_ret::listar_tiporet();

       require 'class_ciudad.php';
       $ciudad=new ciudad();
       $list_ciudad=$ciudad->listar_ciudad();
      // $list_ciudad=ciudad::listar_ciudad();

       require '../form/importar.php';
     exit();
     break;

     case 44:
     session_start();
     if($_SESSION["usuario"])
     {
     session_destroy();
     }
     ?>

     <script type="text/javascript">
       window.location="../form/menu_admin.php";
     </script>

     <?php
     exit();
     break;

}
 ?>
