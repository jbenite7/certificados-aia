<?php
class importacion
{
var $archivo;

  function archivo($arch)
  {
    $this->$archivo=$arch;
  }

  function cargar($arch,$empresa,$tipo,$ciudad,$inicio,$fin,$emision)
  {
         if ($arch['name']=="")
          {

               echo '<script language="javascript">alert("No se ha cargado ningun archivo")</script>';
          }
          elseif($arch['type']!="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" && $arch['type']!="application/vnd.ms-excel")
          {
            echo '<script language="javascript">alert("El archivo no es excel")</script>';
          }
          elseif (empty($empresa))
          {
            echo '<script language="javascript">alert("Empresa incorrecta")</script>';
          }
          elseif (!is_numeric($empresa))
          {
            echo '<script language="javascript">alert("Empresa incorrecta")</script>';
          }
          elseif (strlen($empresa)>12)
          {
            echo '<script language="javascript">alert("Empresa incorrecta")</script>';
          }
          elseif (empty($tipo))
          {
            echo '<script language="javascript">alert("Tipo incorrecto")</script>';
          }
          elseif (!is_numeric($tipo))
          {
            echo '<script language="javascript">alert("Tipo incorrecto")</script>';
          }
          elseif (strlen($tipo)>11)
          {
            echo '<script language="javascript">alert("Tipo incorrecto")</script>';
          }
          elseif (empty($ciudad))
          {
            echo '<script language="javascript">alert("Ciudad incorrecta")</script>';
          }
          elseif (!is_numeric($ciudad))
          {
            echo '<script language="javascript">alert("Ciudad incorrecta")</script>';
          }
          elseif (strlen($ciudad)>5)
          {
            echo '<script language="javascript">alert("Ciudad incorrecta")</script>';
          }
          elseif (empty($inicio)) {
            echo '<script language="javascript">alert("Valor Incorrecto")</script>';
          }
          elseif (empty($fin)) {
            echo '<script language="javascript">alert("Valor Incorrecto")</script>';
          }
          elseif (empty($emision)) {
            echo '<script language="javascript">alert("Valor Incorrecto")</script>';
          }
          else
          {

            //establecer conexion con BD
            require '../conexion/conexion.php';

            //deifinir consulta sql
            $sql="call bus_cod_carga()";

            //preparar consulta sql para evitar sqlinjection
            $resultado=$conexion->prepare($sql);
            //ejecutar la consulta
            $resultado->execute();
            //almacenar la cantidad de registros en la variable confirmacion
            $confirmacion=$resultado->rowCount();
            if($confirmacion)
            {
               $resultado=$resultado->fetch(PDO::FETCH_ASSOC);
               $cod_carga=$resultado["CODIGO"]+1;

            }

             date_default_timezone_set('America/Bogota');
             $fecha=date("Y-m-d");

             $datos=array();
             require 'simplexlsx.class.php';
             $nombre='../carga/'.$fecha."carga".$cod_carga.".xlsx";
             move_uploaded_file($arch['tmp_name'],$nombre);
             $xlsx = new SimpleXLSX($nombre);
            // $xlsx = new SimpleXLSX($arch['tmp_name']);
             foreach ($xlsx->rows() as $fields)
             {
               if($fields[0]!="NIT_TERCERO" && $fields[0]!="" )
               {

                 $nit = $fields[0];
                 $concepto = $fields[1];
                 $base = $fields[2];
                 $retencion = $fields[3];
                 $porcentaje = $fields[4];

                 if($tipo=='1')
                 {
                   $iva = $fields[5];
                 }
                 else {
                   $iva=0;
                 }

                 $empresa=htmlentities(addslashes($empresa));
                 $nit=htmlentities(addslashes($nit));
                 $concepto=htmlentities(addslashes($concepto));
                 $base=htmlentities(addslashes($base));
                 $retencion=htmlentities(addslashes($retencion));
                 $porcentaje=htmlentities(addslashes($porcentaje));
                 $inicio=htmlentities(addslashes($inicio));
                 $fin=htmlentities(addslashes($fin));
                 $ciudad=htmlentities(addslashes($ciudad));
                 $tipo=htmlentities(addslashes($tipo));
                 $emision=htmlentities(addslashes($emision));
                 $iva=htmlentities(addslashes($iva));

                 $sql="call bus_tercero(?)";
                 $resultado=$conexion->prepare($sql);
                 $resultado->execute(array($nit));
                 if(!$resultado->rowCount())
                 {
                   $nomtercero = $fields[6];
                   $sql="call ins_tercero(?,?)";
                   $resultado=$conexion->prepare($sql);
                   $resultado->execute(array($nit,$nomtercero));
                   if($resultado->rowCount())
                   {
                     echo '<script language="javascript">alert("Debe de registrar el tercero "'.$nit.')</script>';
                   }
                   
                  $sql="call bus_usuario(?)";
                  $resultado=$conexion->prepare($sql);
                  $resultado->execute(array($nit));
                  if(!$resultado->rowCount())
                  {
                  
                  
                   $sql="call ins_usuario(?,?,?)";
                   $resultado=$conexion->prepare($sql);
                   $resultado->execute(array($nit,$nit.'*','usuario'));
                   if($resultado->rowCount())
                   {
                    echo '<script language="javascript">alert("Debe de registrar el usuario "'.$nit.')</script>';
                   }
                 } 
               }

                 //definir sentencia sql
                 $sql="call ins_retencion(?,?,?,?,?,?,?,?,?,?,?,?,?,?)";


                 //preparar la consulta
                 $resultado=$conexion->prepare($sql);

                  //ejecucion de la consulta
                 $resultado->execute(array($cod_carga,$nit,$empresa,$concepto,$base,$retencion,$porcentaje,$ciudad,$inicio,$fin,$fecha,$tipo,$emision,$iva));
                 if(!$resultado->rowCount())
                 {

                  array_push($datos,array($nit,$concepto,$base,$retencion,$porcentaje,$iva));

                 }
               }
             }
          }//end else

          if(count($datos)>0)
          {
            echo '<script language="javascript">alert("Error en la importación")</script>';
            require_once '../pdf/fpdf.php';
              $pdf=new FPDF();
              $pdf->SetFont('Helvetica','B',8);
              $pdf->AddPage();
              //encabezado
              $pdf->Cell(25,15,"NIT",1,0,'L');
              $pdf->Cell(65,15,"CONCEPTO",1,0,'L');
              $pdf->Cell(25,15,"BASE",1,0,'L');
              $pdf->Cell(25,15,"RETENCIÓN",1,0,'L');
              $pdf->Cell(25,15,"PORCENTAJE",1,1,'L');

              //body

              for($i=0;$i<count($datos);$i++)
              {
                $pdf->Cell(25,15,$datos[0],1,0,'L');
                $pdf->Cell(65,15,$datos[1],1,0,'L');
                $pdf->Cell(25,15,$datos[2],1,0,'L');
                $pdf->Cell(25,15,$datos[3],1,0,'L');
                $pdf->Cell(25,15,$datos[4],1,1,'L');
              }
          }
          else
          {
            $val=count($datos);
            echo '<script language="javascript">alert("Archivo Importado Exitosamente con el codigo de carga Número"'.$cod_carga.')</script>';
            ?>

               <script type="text/javascript">
                 window.location="../form/menu_admin.php";
               </script>

            <?php
          }

     }//end gurdar

     //muestra el total de las registro almacenados en la BD
     function listar()
     {
       //establecer conexion con BD
       require '../conexion/conexion.php';

       //deifinir consulta sql
       $sql="call lis_retencion()";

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


     function eliminar($cod)
     {
       //establecer conexion con BD
       require '../conexion/conexion.php';

       $codigo=htmlentities(addslashes($cod));

       $consulta=importacion::buscar_retencion($codigo);

       if($consulta)
       {
       //deifinir consulta sql
       $sql="call del_retencion(?)";

       //preparar consulta sql para evitar sqlinjection
       $resultado=$conexion->prepare($sql);
       //ejecutar la consulta
       $resultado->execute(array($codigo));
       //almacenar la cantidad de registros en la variable confirmacion
       $confirmacion=$resultado->rowCount();
       }
       //cerrar conexion a BD
       $conexion=null;
       $resultado=null;
     }//end eliminar

     function eliminarcarga($cod)
     {
       //establecer conexion con BD
       require '../conexion/conexion.php';

       $codigo=htmlentities(addslashes($cod));

       //llamar a la funcion buscar
       $consulta=importacion::buscar_carga($codigo);

       if($consulta)
       {
       //deifinir consulta sql
       $sql="call del_carga(?)";

       //preparar consulta sql para evitar sqlinjection
       $resultado=$conexion->prepare($sql);
       //ejecutar la consulta
       $resultado->execute(array($codigo));
       //almacenar la cantidad de registros en la variable confirmacion
       $confirmacion=$resultado->rowCount();
        }
       //cerrar conexion a BD
       $conexion=null;
       $resultado=null;
     }//end eliminar


     function buscar_retencion($cod)
     {

           //convertir contenido de variable en codigo html para evitar sqlinjection
           $codigo=htmlentities(addslashes($cod));

           //establecer conexion con BD
           require '../conexion/conexion.php';

           //deifinir consulta sql
           $sql="call bus_retencion(?)";

           //preparar consulta sql para evitar sqlinjection
           $resultado=$conexion->prepare($sql);
           $resultado->execute(array($codigo));
           $confirmacion=$resultado->rowCount();

           //cerrar conexion a BD
           $conexion=null;
           $resultado=null;

           return $confirmacion;

     }

     function buscar_carga($cod)
     {

           //convertir contenido de variable en codigo html para evitar sqlinjection
           $codigo=htmlentities(addslashes($cod));

           //establecer conexion con BD
           require '../conexion/conexion.php';

           //deifinir consulta sql
           $sql="call bus_carga(?)";

           //preparar consulta sql para evitar sqlinjection
           $resultado=$conexion->prepare($sql);
           $resultado->execute(array($codigo));
           $confirmacion=$resultado->rowCount();

           //cerrar conexion a BD
           $conexion=null;
           $resultado=null;

           return $confirmacion;

     }


     function actualizar($cod,$ter,$emp,$con,$ciu,$bs,$vr,$por,$inic,$fin,$tipo,$emi,$iva)
     {
       //establecer conexion con BD
       require '../conexion/conexion.php';

       $codigo=htmlentities(addslashes($cod));
       $tercero=htmlentities(addslashes($ter));
       $empresa=htmlentities(addslashes($emp));
       $concepto=htmlentities(addslashes($con));
       $base=htmlentities(addslashes($bs));
       $valor=htmlentities(addslashes($vr));
       $porcentaje=htmlentities(addslashes($por));
       $inicio=htmlentities(addslashes($inic));
       $final=htmlentities(addslashes($fin));
       $ciudad=htmlentities(addslashes($ciu));
       $tiporet=htmlentities(addslashes($tipo));
       $emision=htmlentities(addslashes($emi));
       $iva=htmlentities(addslashes($iva));

       if($codigo!='' && $tercero!='' &&  $empresa!='' && $concepto!='' && $base!='' && $valor!='' && $porcentaje!='' && $inicio!='' && $fin!='' && $ciudad!='' && $tiporet!='' && $emision!='' && $iva!='')
       {
       $consulta=importacion::buscar_retencion($codigo);

       if($consulta)
       {
       //deifinir consulta sql
       $sql="call upd_retencion(?,?,?,?,?,?,?,?,?,?,?,?,?)";

       //preparar consulta sql para evitar sqlinjection
       $resultado=$conexion->prepare($sql);
       //ejecutar la consulta
       $resultado->execute(array($codigo,$tercero,$empresa,$concepto,$base,$valor,$porcentaje,$ciudad,$inicio,$final,$tiporet,$emision,$iva));
       //almacenar la cantidad de registros en la variable confirmacion
       $confirmacion=$resultado->rowCount();
       }
       //cerrar conexion a BD
       $conexion=null;
       $resultado=null;
     }
  }//end actualizar

}
 ?>
