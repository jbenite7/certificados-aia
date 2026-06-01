<?php
class depto
{//inicio class

  //metodo guardar
  function guardar($cod,$nom)
  {
        //validacion de campos
        if(!is_numeric($cod))
        {
            echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
            ?>

              <script type="text/javascript">
                window.history.back();
              </script>

            <?php
        }
        elseif(strlen($cod)>2)
        {
          echo '<script language="javascript">alert("Código Incorrecto")</script>';
          ?>

            <script type="text/javascript">
              window.history.back();
            </script>

          <?php
        }
        elseif (empty($cod))
        {
          echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
          ?>

            <script type="text/javascript">
              window.history.back();
            </script>

          <?php
        }
        elseif (empty($nom))
        {
          echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
          ?>

            <script type="text/javascript">
              window.history.back();
            </script>

          <?php
        }
        elseif (strlen($nom)>25)
        {
          echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
          ?>

            <script type="text/javascript">
              window.history.back();
            </script>

          <?php
        }//end validacion
        else
        {
              //convertir caracteres especiales en html
              $nombre=htmlentities(addslashes($nom));
              $codigo=htmlentities(addslashes($cod));

              //llamar a la funcion buscar
              $consulta=depto::buscar($codigo);

               if($consulta)
               {
                echo '<script language="javascript">alert("Ya existe un registro con el codigo ingresado")</script>';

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
                  $sql="call ins_depto(?,?)";

                  //preparar la consulta
                  $resultado=$conexion->prepare($sql);

                  //ejecucion de la consulta
                  $resultado->execute(array($codigo,$nombre));

                  //se almacenan la cantidad de registros insertados en la variable registros
                  $registros=$resultado->rowCount();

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
        $sql="call bus_depto(?)";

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
   $sql="call lis_depto()";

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
   else {
     echo '<script language="javascript">alert("No existen registros")</script>';
   }

   //cerrar conexion a BD
   $conexion=null;
   $resultado=null;
 }//end listar


 //metodo actualizar
 function actualizar($cod,$nom)
 {
       //validacion de campos
       if(!is_numeric($cod))
       {
           echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
       }
       elseif(strlen($cod)>2)
       {
         echo '<script language="javascript">alert("Código Incorrecto")</script>';
       }
       elseif (empty($cod))
       {
         echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
       }
       elseif (empty($nom))
       {
         echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
       }
       elseif (strlen($nom)>25)
       {
         echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
       }//end validacion
       else
       {
             //convertir caracteres especiales en html
             $nombre=htmlentities(addslashes($nom));
             $codigo=htmlentities(addslashes($cod));

             //llamar a la funcion buscar
             $consulta=depto::buscar($codigo);

              if(!$consulta)
              {
               echo '<script language="javascript">alert("No existe un registro con eete codigo")</script>';
              }
             else
             {

                 //conexion con BD
                 require '../conexion/conexion.php';

                 //definir sentencia sql
                 $sql="call upd_depto(?,?)";

                 //preparar la consulta
                 $resultado=$conexion->prepare($sql);

                 //ejecucion de la consulta
                 $resultado->execute(array($codigo,$nombre));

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
       elseif(strlen($cod)>2)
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
             $consulta=depto::buscar($codigo);

              if(!$consulta)
              {
               echo '<script language="javascript">alert("No existe un registro con eete codigo")</script>';
              }
             else
             {

                 //conexion con BD
                 require '../conexion/conexion.php';

                 //definir sentencia sql
                 $sql="call del_depto(?)";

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
                   echo '<script language="javascript">alert("depto eliminada")</script>';
                 }
                 else
                 {
                   echo '<script language="javascript">alert("La depto no fue eliminada")</script>';
                 }
           }//end else buscar

       }//end else


 }//end actualizar

 //muestra el total de las registro almacenados en la BD
 function listar_depto()
 {
   //establecer conexion con BD
   require '../conexion/conexion.php';

   //deifinir consulta sql
   $sql="call lis_depto()";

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
         array_push($datos,array($registros["codigo"],$registros["nombre"]));

     }

  return $datos;
   }
   else {
     echo '<script language="javascript">alert("No existen registros")</script>';
   }

   //cerrar conexion a BD
   $conexion=null;
   $resultado=null;
 }//end listar


}//end class

 ?>
