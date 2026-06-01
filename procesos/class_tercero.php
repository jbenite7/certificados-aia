<?php
class tercero
{//inicio class


  //metodo guardar
  function guardar($id,$nom)
  {
        //validacion de campos
        if(!is_numeric($id))
        {
            echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
            ?>

              <script type="text/javascript">
                window.history.back();
              </script>

            <?php
        }
        elseif(strlen($id)>12)
        {
          echo '<script language="javascript">alert("Código Incorrecto")</script>';
          ?>

            <script type="text/javascript">
              window.history.back();
            </script>

          <?php
        }
        elseif (empty($id))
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
              $id=htmlentities(addslashes($id));


              //llamar a la funcion buscar
              $consulta=tercero::buscar($id);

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
                  $sql="call ins_tercero(?,?)";

                  //preparar la consulta
                  $resultado=$conexion->prepare($sql);

                  //ejecucion de la consulta
                  $resultado->execute(array($id,$nombre));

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


  function buscar($nit)
  {

        //convertir contenido de variable en digito html para evitar sqlinjection
        $id=htmlentities(addslashes($nit));

        //establecer conexion con BD
        require '../conexion/conexion.php';

        //deifinir consulta sql
        $sql="call bus_tercero(?)";

        //preparar consulta sql para evitar sqlinjection
        $resultado=$conexion->prepare($sql);
        $resultado->execute(array($id));

        if($resultado->rowCount())
        {


        while ($registros=$resultado->fetch(PDO::FETCH_ASSOC))
        {

         $confirmacion=$registros["nombre"];


        }



        //cerrar conexion a BD
        $conexion=null;
        $resultado=null;

        return $confirmacion;
      }

  }


 //muestra el total de las registro almacenados en la BD
 function listar()
 {
   //establecer conexion con BD
   require '../conexion/conexion.php';

   //deifinir consulta sql
   $sql="call lis_tercero()";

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
 function actualizar($id,$nom,$dig)
 {
       //validacion de campos
       if(!is_numeric($id))
       {
           echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
       }
       elseif(strlen($id)>12)
       {
         echo '<script language="javascript">alert("Código Incorrecto")</script>';
       }
       elseif (empty($id))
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
             $digito=htmlentities(addslashes($dig));
             $id=htmlentities(addslashes($id));

             //llamar a la funcion buscar
             $consulta=tercero::buscar($id);

              if(!$consulta)
              {
               echo '<script language="javascript">alert("No existe un registro con eete digito")</script>';
              }
             else
             {

                 //conexion con BD
                 require '../conexion/conexion.php';

                 //definir sentencia sql
                 $sql="call upd_tercero(?,?)";

                 //preparar la consulta
                 $resultado=$conexion->prepare($sql);

                 //ejecucion de la consulta
                 $resultado->execute(array($id,$nombre));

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
 function eliminar($id)
 {
       //validacion de campos
       if(!is_numeric($id))
       {
           echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
       }
       elseif(strlen($id)>12)
       {
         echo '<script language="javascript">alert("Código Incorrecto")</script>';
       }
       elseif (empty($id))
       {
         echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
       }//end validacion
       else
       {
             //convertir caracteres especiales en html
             $id=htmlentities(addslashes($id));

             //llamar a la funcion buscar
             $consulta=tercero::buscar($id);

              if(!$consulta)
              {
               echo '<script language="javascript">alert("No existe un registro con eete digito")</script>';
              }
             else
             {

                 //conexion con BD
                 require '../conexion/conexion.php';

                 //definir sentencia sql
                 $sql="call del_tercero(?)";

                 //preparar la consulta
                 $resultado=$conexion->prepare($sql);

                 //ejecucion de la consulta
                 $resultado->execute(array($id));

                 //se almacenan la cantidad de registros insertados en la variable registros
                 $registros=$resultado->rowCount();

                 //cerrar conexion a BD
                 $conexion=null;
                 $resultado=null;
                 if($registros)
                 {
                   echo '<script language="javascript">alert("tercero eliminada")</script>';
                 }
                 else
                 {
                   echo '<script language="javascript">alert("La tercero no fue eliminada")</script>';
                 }
           }//end else buscar

       }//end else


 }//end actualizar


}//end class

 ?>
