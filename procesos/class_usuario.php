<?php
class usuario{

  function login($usr,$pass)
  {
    

    require '../conexion/conexion.php';

    $us=htmlentities(addslashes($usr));
    $pwd=htmlentities(addslashes($pass));
    $sql="call bus_usuario(?)";
   
    $resultado=$conexion->prepare($sql);
    $resultado->execute(array($us));
    $numreg=$resultado->rowcount();
    
    
    if($numreg)
    {
      $registros=$resultado->fetch(PDO::FETCH_ASSOC);
      if(substr($registros["password"],0,4)=="$2y$")
      {
        if(password_verify($pwd,$registros["password"]))
        {
          setcookie("perfil",$registros["perfil"],time()-1);
          setcookie("perfil",$registros["perfil"]);
          session_start();
          $_SESSION["usuario"]=$registros["perfil"];
          if($registros["perfil"]=="administrador")
          {
            ?>

            <script type="text/javascript">
              window.location="../form/menu_admin.php";
            </script>

        <?php
          }
        }
        else {
          ?>

          <script type="text/javascript">
            alert("USUARIO Y/O CONTRASEÑA INCORRECTOS");
            window.location="../index.php";
          </script>

      <?php
        }

      }
      else {
        $sql="call login(?,?)";
        $resultado=$conexion->prepare($sql);
        $resultado->execute(array($us,$pwd));
        $numreg=$resultado->rowcount();
        if($numreg)
        {

        session_start();
        $registros=$resultado->fetch(PDO::FETCH_ASSOC);
        $_SESSION["usuario"]=$registros["perfil"];
        if($registros["perfil"]=="administrador")
        {
        header("location:../form/menu_admin.php");
        }
        }
        elseif($registros["perfil"]!="usuario") {
          ?>

          <script type="text/javascript">
            alert("USUARIO Y/O CONTRASEÑA INCORRECTOS");
            window.location="../index.php";
          </script>

      <?php
        }

      }
    }
  }//end loguin

  //metodo guardar
  function guardar($usu,$pass,$per)
  {
        //validacion de campos
        if(empty($usu))
        {
            echo '<script language="javascript">alert("Usuario Incorrecto")</script>';
        }
        elseif(strlen($usu)>20)
        {
          echo '<script language="javascript">alert("Usuario Incorrecto")</script>';
        }
        elseif (empty($pass))
        {
          echo '<script language="javascript">alert("El password no puede estar vacio")</script>';
        }
        elseif (strlen($pass)>255)
        {
          echo '<script language="javascript">alert("Password Incorrecto")</script>';
        }
        elseif(empty($per))
        {
          echo '<script language="javascript">alert("Perfil no puede estar vacio")</script>';
        }
        elseif (strlen($per)>15)
        {
          echo '<script language="javascript">alert("Perfil Incorrecto")</script>';
        }//end validacion
        else
        {
              //convertir caracteres especiales en html
              $usuario=htmlentities(addslashes($usu));
              $password=htmlentities(addslashes($pass));
              $perfil=htmlentities(addslashes($per));
               $passw=password_hash(htmlentities(addslashes($password)),PASSWORD_DEFAULT);

              //llamar a la funcion buscar
              $consulta=usuario::buscar($usuario);

               if($consulta)
               {
                echo '<script language="javascript">alert("Ya existe un registro para el usuario ingresado")</script>';
               }
              else
              {

                  //conexion con BD
                  require '../conexion/conexion.php';

                  //definir sentencia sql
                  $sql="call ins_usuario(?,?,?)";

                  //preparar la consulta
                  $resultado=$conexion->prepare($sql);

                  //ejecucion de la consulta
                  $resultado->execute(array($usuario,$passw,$perfil));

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
                  }
            }//end else buscar

        }//end else


  }//end guardar

  function buscar($usu)
  {

        //convertir contenido de variable en codigo html para evitar sqlinjection
        $usuario=htmlentities(addslashes($usu));

        //establecer conexion con BD
        require '../conexion/conexion.php';

        //deifinir consulta sql
        $sql="call bus_usuario(?)";

        //preparar consulta sql para evitar sqlinjection
        $resultado=$conexion->prepare($sql);
        $resultado->execute(array($usuario));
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
    $sql="call lis_usuario()";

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


  //metodo eliminar
  function eliminar($usu)
  {
        //validacion de campos
        if(empty($usu))
        {
            echo '<script language="javascript">alert("Usuario Incorrecto")</script>';
        }
        elseif(strlen($usu)>20)
        {
          echo '<script language="javascript">alert("Usuario Incorrecto")</script>';
        }
       else
        {
              //convertir caracteres especiales en html
              $usuario=htmlentities(addslashes($usu));

              //llamar a la funcion buscar
              $consulta=usuario::buscar($usuario);

               if(!$consulta)
               {
                echo '<script language="javascript">alert("No existe un registro para el usuario ingresado")</script>';
               }
              else
              {

                  //conexion con BD
                  require '../conexion/conexion.php';

                  //definir sentencia sql
                  $sql="call del_usuario(?)";

                  //preparar la consulta
                  $resultado=$conexion->prepare($sql);

                  //ejecucion de la consulta
                  $resultado->execute(array($usuario));

                  //se almacenan la cantidad de registros insertados en la variable registros
                  $registros=$resultado->rowCount();

                  //cerrar conexion a BD
                  $conexion=null;
                  $resultado=null;
                  if($registros)
                  {
                    echo '<script language="javascript">alert("Usuario eliminado")</script>';
                  }
                  else
                  {
                    echo '<script language="javascript">alert("Usuario no fue eliminado")</script>';
                  }
            }//end else buscar

        }//end else


  }//end Eliminar


  //metodo guardar
  function actualizar($usu,$pass,$per)
  {
        //validacion de campos
        if(empty($usu))
        {
            echo '<script language="javascript">alert("Usuario Incorrecto")</script>';
        }
        elseif(strlen($usu)>20)
        {
          echo '<script language="javascript">alert("Usuario Incorrecto")</script>';
        }
        elseif (empty($pass))
        {
          echo '<script language="javascript">alert("El password no puede estar vacio")</script>';
        }
        elseif (strlen($pass)>255)
        {
          echo '<script language="javascript">alert("Password Incorrecto")</script>';
        }
        elseif(empty($per))
        {
          echo '<script language="javascript">alert("Perfil no puede estar vacio")</script>';
        }
        elseif (strlen($per)>15)
        {
          echo '<script language="javascript">alert("Perfil Incorrecto")</script>';
        }//end validacion
        else
        {
              //convertir caracteres especiales en html
              $usuario=htmlentities(addslashes($usu));
              $perfil=htmlentities(addslashes($per));
              if(substr($registros["contraseña"],0,4)=="$2y$")
              {
                $password=$pass;

              }
              else {
                $password=htmlentities(addslashes($pass));
                $passw=password_hash(htmlentities(addslashes($password)),PASSWORD_DEFAULT);
              }

              //llamar a la funcion buscar
              $consulta=usuario::buscar($usuario);

               if(!$consulta)
               {
                echo '<script language="javascript">alert("No existe un registro para el usuario ingresado")</script>';
               }
              else
              {

                  //conexion con BD
                  require '../conexion/conexion.php';

                  //definir sentencia sql
                  $sql="call upd_usuario(?,?,?)";

                  //preparar la consulta
                  $resultado=$conexion->prepare($sql);

                  //ejecucion de la consulta
                  $resultado->execute(array($usuario,$passw,$perfil));

                  //se almacenan la cantidad de registros insertados en la variable registros
                  $registros=$resultado->rowCount();

                  //cerrar conexion a BD
                  $conexion=null;
                  $resultado=null;
                  if($registros)
                  {
                    echo '<script language="javascript">alert("Registro Actualizado")</script>';
                  }
                  else
                  {
                    echo '<script language="javascript">alert("Registro no Actualizado")</script>';
                  }
            }//end else buscar

        }//end else


  }//end Actualizar
}
 ?>
