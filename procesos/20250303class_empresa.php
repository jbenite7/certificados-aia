<?php
class empresa
{//inicio class


  //metodo guardar
  function guardar($cod,$nit,$dig,$nom,$dir,$ciudad,$depto,$logo)
  {
        //validacion de campos
        if(!is_numeric($cod))
        {
            echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
        }
        elseif(strlen($cod)>4)
        {
          echo '<script language="javascript">alert("Código Incorrecto")</script>';
        }
        elseif (empty($cod))
        {
          echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
        }
        if(!is_numeric($nit))
        {
            echo '<script language="javascript">alert("Nit debe ser Numérico")</script>';
        }
        elseif(strlen($nit)>12)
        {
          echo '<script language="javascript">alert("Nit Incorrecto")</script>';
        }
        elseif (empty($nit))
        {
          echo '<script language="javascript">alert("Nitno puede estar vacio")</script>';
        }
        if(!is_numeric($dig))
        {
            echo '<script language="javascript">alert("Digito debe ser Numérico")</script>';
        }
        elseif(strlen($dig)>2)
        {
          echo '<script language="javascript">alert("Digito Incorrecto")</script>';
        }
        elseif (empty($dig))
        {
          echo '<script language="javascript">alert("Digito no puede estar vacio")</script>';
        }
        elseif (empty($nom))
        {
          echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
        }
        elseif (strlen($nom)>100)
        {
          echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
        }
        elseif (empty($dir))
        {
          echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
        }
        elseif (strlen($dir)>50)
        {
          echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
        }
        if(!is_numeric($ciudad))
        {
            echo '<script language="javascript">alert("Códigode ciudad debe ser Numérico")</script>';
        }
        elseif(strlen($ciudad)>5)
        {
          echo '<script language="javascript">alert("Código de ciudad Incorrecto")</script>';
        }
        elseif (empty($ciudad))
        {
          echo '<script language="javascript">alert("Código de ciudad no puede estar vacio")</script>';
        }
        if(!is_numeric($depto))
        {
            echo '<script language="javascript">alert("Código de departamento debe ser Numérico")</script>';
        }
        elseif(strlen($depto)>2)
        {
          echo '<script language="javascript">alert("Código de departamento Incorrecto")</script>';
        }
        elseif (empty($depto))
        {
          echo '<script language="javascript">alert("Código de departamento no puede estar vacio")</script>';
        }
        elseif ($logo['name']!="" &&( $logo['size']>51200 || $logo['type']!="image/png"))
        {

           echo '<script language="javascript">alert("Error en el formato o el tamaño de archivo")</script>';



        }
        else
        {
              //convertir caracteres especiales en html
              $nombre=htmlentities(addslashes($nom));
              $codigo=htmlentities(addslashes($cod));
              $nit=htmlentities(addslashes($nit));
              $direccion=htmlentities(addslashes($dir));
              $digito=htmlentities(addslashes($dig));
              $ciudad=htmlentities(addslashes($ciudad));
              $depto=htmlentities(addslashes($depto));

              //llamar a la funcion buscar
              $emp=new empresa();
              $consulta=$emp->buscar($nit);

               if($consulta)
               {
                echo '<script language="javascript">alert("Ya existe un registro con el nit ingresado")</script>';

                  ?>

                    <script type="text/javascript">
                      window.location="../form/menu_admin.php";
                    </script>

                  <?php
               }
              else
              {

                  //conexion con BD
                  require '../conexion/conexion.php';

                  //definir sentencia sql
                  $sql="call ins_empresa(?,?,?,?,?,?,?)";

                  //preparar la consulta
                  $resultado=$conexion->prepare($sql);

                  //ejecucion de la consulta
                  $resultado->execute(array($nit,$digito,$nombre,$direccion,$ciudad,$depto,$codigo));

                  //se almacenan la cantidad de registros insertados en la variable registros
                  $registros=$resultado->rowCount();

                  if($logo['name'])
                  {
                    //ruta de destino
                    $ruta=$_SERVER['DOCUMENT_ROOT'].'/certificados/imagenes/';
                    $nombre_archivo="CIA_".$nit.".png";
                    move_uploaded_file($logo['tmp_name'],$ruta.$nombre_archivo);


                 }

                  //cerrar conexion a BD
                  $conexion=null;
                  $resultado=null;
                  if($registros)
                  {
                    echo '<script language="javascript">alert("Registro guardado")</script>';

                      ?>

                        <script type="text/javascript">
                          window.location="../form/menu_admin.php";
                        </script>

                     <?php
                  }
                  else
                  {
                    echo '<script language="javascript">alert("Registro no guardado")</script>';

                     ?>

                        <script type="text/javascript">
                          window.location="../form/menu_admin.php";
                        </script>

                     <?php
                  }
            }//end else buscar

        }//end else


  }//end guardar


  function buscar($cod)
  {

        //convertir contenido de variable en codigo html para evitar sqlinjection
        $codigo=htmlentities(addslashes($cod));

        //establecer conexion con BD
        require '../conexion/conexion.php';

        //deifinir consulta sql
        $sql="call bus_empresa(?)";

        //preparar consulta sql para evitar sqlinjection
        $resultado=$conexion->prepare($sql);
        $resultado->execute(array($codigo));
        $confirmacion=$resultado->rowCount();

        //cerrar conexion a BD
        $conexion=null;
        $resultado=null;

        return $confirmacion;

  }


 //muestra el total de las registro almacenados en la BD
 function listar()
 {
   //establecer conexion con BD
   require '../conexion/conexion.php';

   //deifinir consulta sql
   $sql="call lis_empresa()";

   //preparar consulta sql para evitar sqlinjection
   $resultado=$conexion->prepare($sql);
   //ejecutar la consulta
   $resultado->execute();
   //almacenar la cantidad de registros en la variable confirmacion
   $confirmacion=$resultado->rowCount();
   if($confirmacion)
   {

     while ($registros=$resultado->fetch(PDO::FETCH_ASSOC))
     {
       $datos["data"][] = $registros;

     }

     echo json_encode($datos);
   }

   //cerrar conexion a BD
   $conexion=null;
   $resultado=null;
 }//end listar


 //metodo actualizar
 function actualizar($cod,$nit,$dig,$nom,$dir,$ciudad,$depto)
 {
   //validacion de campos
  if(strlen($cod)>4)
   {
     echo '<script language="javascript">alert("Código Incorrecto")</script>';
   }
   elseif (empty($cod))
   {
     echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
   }
   if(!is_numeric($nit))
   {
       echo '<script language="javascript">alert("Nit debe ser Numérico")</script>';
   }
   elseif(strlen($nit)>12)
   {
     echo '<script language="javascript">alert("Nit Incorrecto")</script>';
   }
   elseif (empty($nit))
   {
     echo '<script language="javascript">alert("Nitno puede estar vacio")</script>';
   }
   if(!is_numeric($dig))
   {
       echo '<script language="javascript">alert("Digito debe ser Numérico")</script>';
   }
   elseif(strlen($dig)>2)
   {
     echo '<script language="javascript">alert("Digito Incorrecto")</script>';
   }
   elseif (empty($dig))
   {
     echo '<script language="javascript">alert("Digito no puede estar vacio")</script>';
   }
   elseif (empty($nom))
   {
     echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
   }
   elseif (strlen($nom)>100)
   {
     echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
   }
   elseif (empty($dir))
   {
     echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
   }
   elseif (strlen($dir)>50)
   {
     echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
   }
   if(!is_numeric($ciudad))
   {
       echo '<script language="javascript">alert("Códigode ciudad debe ser Numérico")</script>';
   }
   elseif(strlen($ciudad)>4)
   {
     echo '<script language="javascript">alert("Código de ciudad Incorrecto")</script>';
   }
   elseif (empty($ciudad))
   {
     echo '<script language="javascript">alert("Código de ciudad no puede estar vacio")</script>';
   }
   if(!is_numeric($depto))
   {
       echo '<script language="javascript">alert("Código de departamento debe ser Numérico")</script>';
   }
   elseif(strlen($depto)>2)
   {
     echo '<script language="javascript">alert("Código de departamento Incorrecto")</script>';
   }
   elseif (empty($depto))
   {
     echo '<script language="javascript">alert("Código de departamento no puede estar vacio")</script>';
   }
   else
   {
         //convertir caracteres especiales en html
         $nombre=htmlentities(addslashes($nom));
         $codigo=htmlentities(addslashes($cod));
         $nit=htmlentities(addslashes($nit));
         $direccion=htmlentities(addslashes($dir));
         $digito=htmlentities(addslashes($dig));
         $ciudad=htmlentities(addslashes($ciudad));
         $depto=htmlentities(addslashes($depto));

             //llamar a la funcion buscar
             $emp=new empresa();
             $consulta=$emp->buscar($nit);

              if(!$consulta)
              {
               echo '<script language="javascript">alert("No existe un registro con eete codigo")</script>';
              }
             else
             {


                 //conexion con BD
                 require '../conexion/conexion.php';

                 //definir sentencia sql
                 $sql="call upd_empresa(?,?,?,?,?,?,?)";

                 //preparar la consulta
               $resultado=$conexion->prepare($sql);

                 //ejecucion de la consulta
                 $resultado->execute(array($nit,$digito,$nombre,$direccion,$ciudad,$depto,$codigo));

                 //se almacenan la cantidad de registros insertados en la variable registros
                 $registros=$resultado->rowCount();

                 //cerrar conexion a BD
                 $conexion=null;
                 $resultado=null;
                 if($registros)
                 {
                   echo '<script language="javascript">alert("Registro actualizado")</script>';
                 }
                 else
                 {
                   echo '<script language="javascript">alert("Registro no gactualizado")</script>';
                 }
           }//end else buscar

       }//end else


 }//end actualizar

 //metodo eliminar
 function eliminar($cod)
 {
       //validacion de campos
       if(!is_numeric($cod))
       {
           echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
       }
       elseif(strlen($cod)>12)
       {
         echo '<script language="javascript">alert("Código Incorrecto")</script>';
       }
       elseif (empty($cod))
       {
         echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
       }//end validacion
       else
       {
             //convertir caracteres especiales en html
             $codigo=htmlentities(addslashes($cod));

             //llamar a la funcion buscar
             $emp=new empresa();
              $consulta=$emp->buscar($codigo);

              if(!$consulta)
              {
               echo '<script language="javascript">alert("No existe un registro con este codigo")</script>';
              }
             else
             {

                 //conexion con BD
                 require '../conexion/conexion.php';

                 //definir sentencia sql
                 $sql="call del_empresa(?)";

                 //preparar la consulta
                 $resultado=$conexion->prepare($sql);

                 //ejecucion de la consulta
                 $resultado->execute(array($codigo));

                 //se almacenan la cantidad de registros insertados en la variable registros
                 $registros=$resultado->rowCount();

                 //cerrar conexion a BD
                 $conexion=null;
                 $resultado=null;
                 if($registros)
                 {
                   echo '<script language="javascript">alert("empresa eliminada")</script>';
                 }
                 else
                 {
                   echo '<script language="javascript">alert("La empresa no fue eliminada")</script>';
                 }
           }//end else buscar

       }//end else


 }//end actualizar

 //muestra el total de las registro almacenados en la BD
 function listar_empresa()
 {
   //establecer conexion con BD
   require '../conexion/conexion.php';

   //deifinir consulta sql
   $sql="call lis_empresa()";

   //preparar consulta sql para evitar sqlinjection
   $resultado=$conexion->prepare($sql);
   //ejecutar la consulta
   $resultado->execute();
   //almacenar la cantidad de registros en la variable confirmacion
   $confirmacion=$resultado->rowCount();
   if($confirmacion)
   {
     $datos=array();
     while ($registros=$resultado->fetch(PDO::FETCH_ASSOC))
     {

       array_push($datos,array($registros["nit"],$registros["nombre"]));

     }

     return $datos;
   }

   //cerrar conexion a BD
   $conexion=null;
   $resultado=null;
 }//end listar

function actualizar_logo($emp,$logo)
{
      if(empty($emp))
      {
        echo '<script language="javascript">alert("Empresa no Existe")</script>';
      }
      elseif ($logo['name']!="" && ($logo['size']>51200 || $logo['type']!="image/png"))
      {
       echo '<script language="javascript">alert("Error en el formato o el tamaño de archivo")</script>';
      }
      else {

                 if($logo['name'])
                  {
                    //ruta de destino
                    $ruta=$_SERVER['DOCUMENT_ROOT'].'/certificados/imagenes/';
                    $nombre_archivo="CIA_".$emp.".png";
                    //unlink($ruta.$nombre_archivo);
                    move_uploaded_file($logo['tmp_name'],$ruta.$nombre_archivo);

                 }
                   ?>

                        <script type="text/javascript">
                          window.location="../form/menu_admin.php";
                        </script>

                     <?php
      }

}

}//end class

 ?>
