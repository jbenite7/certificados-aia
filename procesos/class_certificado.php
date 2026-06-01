<?php

class certificado{

/*  function certificado($nit,$cia,$tipo,$fecha)
  {
    $this->$nit=$nit;
    $this->$compania=$cia;
    $this->$tipo=$tipo;
    $this->$fecha=$fecha;
  }
*/
  function archivos($nit,$cia,$tipo,$fecha)
  {
    //validacion de campos
    if(!is_numeric($nit))
    {
        echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
    }
    elseif(strlen($nit)>12)
    {
      echo '<script language="javascript">alert("Código Incorrecto")</script>';
    }
    elseif (empty($nit))
    {
      echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
    }
    elseif (empty($cia))
    {
      echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
    }
    elseif (strlen($cia)>12)
    {
      echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
    }
    elseif (!is_numeric($cia))
    {
      echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
    }
    elseif (empty($tipo))
    {
      echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
    }
    elseif (strlen($tipo)>2)
    {
      echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
    }
    elseif (!is_numeric($tipo))
    {
      echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
    }
    elseif (empty($fecha))
    {
      echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
    }
    elseif (strlen($fecha)>4)
    {
      echo '<script language="javascript">alert("Nombre Incorrecto")</script>';
    }
    elseif (!is_numeric($fecha))
    {
      echo '<script language="javascript">alert("Nombre no puede estar vacio")</script>';
    }

    //end validacion
    else
    {
          //convertir caracteres especiales en html
          $id=htmlentities(addslashes($nit));
          $compania=htmlentities(addslashes($cia));
          $tiporet=htmlentities(addslashes($tipo));
          $ano=htmlentities(addslashes($fecha));
          
      
              //conexion con BD
              require '../conexion/conexion.php';

              //definir sentencia sql
              $sql="call bus_certificados(?,?,?,?)";

              //preparar la consulta
              $resultado=$conexion->prepare($sql);

              //ejecucion de la consulta
              $resultado->execute(array($id,$ano,$tiporet,$compania));

              //se almacenan la cantidad de registros insertados en la variable registros
              $registros=$resultado->rowCount();

             if($registros)
              {
                $datos=array();
                while ($registros=$resultado->fetch(PDO::FETCH_ASSOC))
                {

                $datos["data"][] = $registros;

              //   array_push($datos,array($registros["codigo"],$registros["fecha_inicial"],$registros["fecha_final"]));

                }

              echo json_encode($datos);
              }
              else
              {

                echo '<script language="javascript">alert("Registro no guardado"'. $id.$ano.$tiporet.$compania. ')</script>';

              }
              //cerrar conexion a BD
              $conexion=null;
              $resultado=null;


    }//end else
  }


  function generar_archivo($cod)
  {
    //validacion de campos
    if(!is_numeric($cod))
    {
        echo '<script language="javascript">alert("Código debe ser Numérico")</script>';
    }
    elseif(strlen($cod)>11)
    {
      echo '<script language="javascript">alert("Código Incorrecto")</script>';
    }
    elseif (empty($cod))
    {
      echo '<script language="javascript">alert("Código no puede estar vacio")</script>';
    }
      //end validacion
    else
    {
          //convertir caracteres especiales en html
          $codigo=htmlentities(addslashes($cod));
                  //conexion con BD
              require '../conexion/conexion.php';

              //definir sentencia sql
              $sql="call gen_certificados(?)";

              //preparar la consulta
              $resultado=$conexion->prepare($sql);

              //ejecucion de la consulta
              $resultado->execute(array($codigo));

              //se almacenan la cantidad de registros insertados en la variable registros
              $registros=$resultado->rowCount();

             if($registros)
              {


                //$registros=$resultado->fetch(PDO::FETCH_ASSOC);
                while ($registros=$resultado->fetch(PDO::FETCH_ASSOC))
                {

                $logo='../imagenes/'."CIA_".$registros["id_empresa_ret"].".png";

                  require_once '../pdf/fpdf.php';
                    $pdf=new FPDF();
                    $pdf->SetFont('Helvetica','B',8);
                    $pdf->AddPage();
                    $pdf->Image($logo,20,15,33);
                     $pdf->Cell(190,30,$registros["empresa"],1,0,'C');
                     $pdf->Cell(35,15,"",0,1,'L');
                     $pdf->Cell(190,15,iconv('UTF-8','ISO-8859-2',$registros["retencion"]),0,1,'C');
                      $pdf->Cell(190,25,"",1,0,'C');
                      $pdf->Cell(35,2,"",0,1,'L');

                     $pdf->Cell(100,10,iconv('UTF-8', 'ISO-8859-2',"Período"),0,0,'L');
                     $pdf->Cell(40,8,iconv('UTF-8', 'ISO-8859-2',"Fecha de Emisión"),1,0,'L');
                     $pdf->Cell(40,8,$registros["fecha_emision"],1,1,'L');
                     $pdf->Cell(35,2,"",0,1,'L');
                     $pdf->Cell(40,5,"Desde:".$registros["fecha_inicial"],0,0,'L');
                     $pdf->Cell(60,5,"Hasta:".$registros["fecha_final"],0,0,'L');
                     $pdf->Cell(40,8,iconv('UTF-8', 'ISO-8859-1',"Año Gravable"),1,0,'L');
                     $pdf->Cell(40,8,substr($registros["fecha_inicial"],0,4),1,1,'L');



                    $pdf->Cell(190,22,"",1,0,'C');
                    $pdf->Cell(35,6,"",0,1,'L');
                    $pdf->Cell(105,8,iconv('UTF-8', 'ISO-8859-2', "Empresa retenedora"),1,0,'C');
                  
                    
                      $pdf->Cell(25,8,iconv('UTF-8', 'ISO-8859-2', "CC o NIT"),1,1,'L');
                      //$pdf->Cell(68,8,iconv('UTF-8', 'ISO-8859-2', "Ciudad donde se practicó la retención"),1,1,'L');
                     
                     $pdf->Cell(105,8,$registros["empresa"],1,0,'L');
                     $pdf->Cell(25,8,number_format($registros["id_empresa_ret"],0,'','.')."-".$registros["digito"],1,1,'L');
                      //$pdf->Cell(68,7,html_entity_decode($registros["ciudad_empresa_ret"],ENT_QUOTES,"ISO-8859-1"),1,1,'L');

                    

                   
                

                   // $pdf->Cell(190,20,"",1,0,'C');
                    //$pdf->Cell(35,4,"",0,1,'L');
                    $pdf->Cell(65,8,iconv('UTF-8', 'ISO-8859-2', "Dirección empresa retenedora"),1,0,'L');
                    $pdf->Cell(40,8,iconv('UTF-8', 'ISO-8859-2', "Teléfono"),1,0,'L');
                    $pdf->Cell(25,8,iconv('UTF-8', 'ISO-8859-2', "Ciudad"),1,0,'L');
                    $pdf->Cell(60,8,iconv('UTF-8', 'ISO-8859-2', "Departamento"),1,1,'L');
                    $pdf->Cell(65,7,$registros["direccion"],1,0,'L');
                    $pdf->Cell(40,7,$registros["telefono"],1,0,'L');
                    $pdf->Cell(25,7,html_entity_decode($registros["ciudad_empresa_ret"],ENT_QUOTES,"ISO-8859-1"),1,0,'L');
                    $pdf->Cell(60,7,html_entity_decode($registros["depto_empresa_ret"],ENT_QUOTES,"ISO-8859-1"),1,1,'L');


                    $pdf->Cell(190,20,"",1,0,'C');
                    $pdf->Cell(35,5,"",0,1,'L'); 

                     

                     if($registros["retencion"]=='CERTIFICADO DE RETENCION DE IVA')
                     {
                     $pdf->Cell(90,7,iconv('UTF-8', 'ISO-8859-2', "Empresa a quien se le practicó la retención"),1,0,'L');
                     $pdf->Cell(25,7,iconv('UTF-8', 'ISO-8859-2', "CC o NIT"),1,0,'L');
                     $pdf->Cell(75,7,iconv('UTF-8', 'ISO-8859-2', "Ciudad donde se practicó y consignó la retención"),1,1,'L');
                     $pdf->Cell(90,10,html_entity_decode($registros["tercero"],ENT_QUOTES,"ISO-8859-1"),0,0,'L');
                     $pdf->Cell(25,7,number_format($registros["id_tercero"],0,'','.'),1,0,'L');
                     //$pdf->Cell(75,7,html_entity_decode($registros["municipio"],ENT_QUOTES,"ISO-8859-1"),1,1,'L');
                     $pdf->Cell(75,7,html_entity_decode($registros["ciudad_empresa_ret"],ENT_QUOTES,"ISO-8859-1"),1,1,'L');
                     }
                     else{
                      $pdf->Cell(90,7,iconv('UTF-8', 'ISO-8859-2', "Empresa a quien se le practicó la retención"),1,0,'L');
                      $pdf->Cell(25,7,iconv('UTF-8', 'ISO-8859-2', "CC o NIT"),1,1,'L');  
                        // $pdf->Cell(75,7,iconv('UTF-8', 'ISO-8859-2', "Ciudad donde se practicó y consignó la retención"),1,1,'L');
                     $pdf->Cell(90,10,html_entity_decode($registros["tercero"],ENT_QUOTES,"ISO-8859-1"),0,0,'L');
                     $pdf->Cell(25,7,number_format($registros["id_tercero"],0,'','.'),1,1,'L');
                     //$pdf->Cell(75,7,html_entity_decode($registros["municipio"],ENT_QUOTES,"ISO-8859-1"),1,1,'L');
                     }

                   
                
                     $pdf->Cell(190,3,"",1,1,'C');
                     

                     if($registros["iva"]>0)
                     {
                       $pdf->Cell(70,8,iconv('UTF-8', 'ISO-8859-2', "Concepto"),1,0,'L');
                        $pdf->Cell(30,8,iconv('UTF-8', 'ISO-8859-2', "Porcentaje"),1,0,'L');
                        $pdf->Cell(30,8,iconv('UTF-8', 'ISO-8859-2', "Base"),1,0,'L');
                        $pdf->Cell(30,8,iconv('UTF-8', 'ISO-8859-2', "IVA"),1,0,'L');
                        $pdf->Cell(30,8,iconv('UTF-8', 'ISO-8859-2', "Retención"),1,1,'L');
                         $resultado->closeCursor();
                       $sql2="call cuerpo_cert(?)";
                       $resultado2=$conexion->prepare($sql2);
                       $resultado2->execute(array($codigo));

                       while ($registros2=$resultado2->fetch(PDO::FETCH_ASSOC))
                       {

                     $pdf->Cell(70,8,iconv('UTF-8', 'ISO-8859-2',$registros2["concepto"]),1,0,'L');
                     $pdf->Cell(30,8,number_format($registros2["porcentaje_ret"],1,'.','')."%",1,0,'L');
                     $pdf->Cell(30,8,"$".number_format($registros2["base_ret"],2,',','.'),1,0,'L');
                     $pdf->Cell(30,8,"$".number_format($registros2["iva"],2,',','.'),1,0,'L');
                     $pdf->Cell(30,8,"$".number_format($registros2["valor_ret"],2,',',"."),1,1,'L');
                      }
                     }
                     else
                     {
                     $pdf->Cell(70,8,iconv('UTF-8', 'ISO-8859-2', "Concepto"),1,0,'L');
                     //$pdf->Cell(40,8,iconv('UTF-8', 'ISO-8859-2', "Ciudad donde se practicó y consignó la retención"),1,0,'L');
                     $pdf->Cell(16,8,iconv('UTF-8', 'ISO-8859-2', "porcentaje"),1,0,'L');
                     $pdf->Cell(33,8,iconv('UTF-8', 'ISO-8859-2', "Base"),1,0,'L');
                     $pdf->Cell(31,8,iconv('UTF-8', 'ISO-8859-2', "Retención"),1,0,'L');
                     $pdf->MultiCell(40,4,iconv('UTF-8', 'ISO-8859-2', "Ciudad donde se practicó y consignó la retención"),1,'L');

                     $resultado->closeCursor();
                   $sql2="call cuerpo_cert(?)";
                   $resultado2=$conexion->prepare($sql2);
                   $resultado2->execute(array($codigo));

                   while ($registros2=$resultado2->fetch(PDO::FETCH_ASSOC))
                   {
                     $pdf->Cell(70,8,iconv('UTF-8', 'ISO-8859-2',$registros2["concepto"]),1,0,'L');
                    
                     $pdf->Cell(16,8,number_format($registros2["porcentaje_ret"],2,'.','')."%",1,0,'L');
                     $pdf->Cell(33,8,"$".number_format($registros2["base_ret"],2,',','.'),1,0,'L');
                     $pdf->Cell(31,8,"$".number_format($registros2["valor_ret"],2,',','.'),1,0,'L');
                     $pdf->Cell(40,8,iconv('UTF-8', 'ISO-8859-2',$registros2["municipio"]),1,1,'L');

                     }

                  }

                     $pdf->Cell(190,50,"",1,1,'L');
                      $pdf->Cell(190,20,"No se Requiere Firma Autografa D.R.836/1991 ART. 10",1,1,'L');
                     $pdf->OutPut();


                     $pdf->OutPut();



                }

              }
              else
              {
                echo '<script language="javascript">alert("Registro no guardado")</script>';
              }
              //cerrar conexion a BD
              $conexion=null;
              $resultado=null;


    }//end else
  }

}

 ?>
