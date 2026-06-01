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
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

    <!--CSS-->
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/buttons.bootstrap.min.css">
    <title>IMPORTACION</title>
    <script type="text/javascript">
    var idioma={
       "sProcessing":     "Procesando...",
       "sLengthMenu":     "Mostrar _MENU_ registros",
       "sZeroRecords":    "No se encontraron resultados",
       "sEmptyTable":     "Ningún dato disponible en esta tabla",
       "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
       "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
       "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
       "sInfoPostFix":    "",
       "sSearch":         "Buscar:",
       "sUrl":            "",
       "sInfoThousands":  ",",
       "sLoadingRecords": "Cargando...",
       "oPaginate": {
           "sFirst":    "Primero",
           "sLast":     "Último",
           "sNext":     "Siguiente",
           "sPrevious": "Anterior"
       },
       "oAria": {
           "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
           "sSortDescending": ": Activar para ordenar la columna de manera descendente"
       }
    }
    </script>
  </head>
  <body class="pt-5">


    <div class="container">
        <div class="">
          <h2 class="text-center">IMPORTACIÓN DE RETENCIONES</h2>
        </div>

        <div class="col-md-8 col-md-offset-4">
        <h1>
        <a href="../form/menu_admin.php" class="btn btn-default"><i class="fa fa-home" aria-hidden="true"></i>&nbsp;INICIO</a>
        <a href="#m_eliminarcarga" class="btn btn-danger pull-right menu" data-toggle="modal"><i class="fa fa-trash" aria-hidden="true"></i>&nbsp;ELIMINAR IMPORTACIÓN</a>
        </h1>
       </div>

        <div class="table-responsive col-md-12">
          <table id="importacion" class="table table-bordered table-hover table-striped">

            <thead>
              <tr>
                <th>ACCIONES</th>
                <th>ID </th>
                <th>ID CARGA</th>
                <th>TERCERO</th>
                <th>CIA</th>
                <th>TIPO DE RETENCIÓN</th>
                <th>CONCEPTO</th>
                <th>BASE</th>
                <th>RETENCIÓN</th>
                <th>PORCENTAJE</th>
                <th>IVA</th>
                <th>CIUDAD</th>
                <th>FECHA DE EMISIÓN</th>
                <th>FECHA INICIAL</th>
                <th>FECHA FINAL</th>
                <th>FECHA CARGA</th>
                <th>ACCIONES</th>
              </tr>
            </thead>

            <tbody>

            </tbody>


            <tfoot>
              <tr>
                <th>ACCIONES</th>
                <th>ID</th>
                <th>ID CARGA</th>
                <th>TERCERO</th>
                <th>CIA</th>
                <th>TIPO DE RETENCIÓN</th>
                <th>CONCEPTO</th>
                <th>BASE</th>
                <th>RETENCIÓN</th>
                <th>PORCENTAJE</th>
                <th>IVA</th>
                <th>CIUDAD</th>
                <th>FECHA DE EMISIÓN</th>
                <th>FECHA INICIAL</th>
                <th>FECHA FINAL</th>
                <th>FECHA CARGA</th>
                <th>ACCIONES</th>
              </tr>
            </tfoot>

          </table>


      </div>

    </div>

    <!--inicio modal-->
        <div class="modal fade" id="m_eliminarcarga">
           <div class="modal-dialog">
             <div class="modal-content">
               <div class="modal-header">
                 <h4 class="modal-tittle">ELIMINAR CARGA</h4>
                 <button tyle="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               </div>
               <div class="modal-body">
                 <div class="form-group ui-front">
                   <label>ID CARGA</label>
                   <input type="text" name="e_codigo" id="e_codigo">
                 </div>

               </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">CERRAR</button>
                  <button type="submit" class="btn btn-danger" id="b_eliminarcarga" data-dismiss="modal">ELIMINAR</button>
                </div>
             </div>
           </div>
        </div>
     <!--fin modal-->


 <!--inicio modal-->
     <div class="modal fade" id="m_actualizar">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-tittle">ACTUALIZAR RETENCIÓN</h4>
              <button tyle="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
              <div class="form-group ui-front">

                <div class="form-group">
                  <label for="a_codigo">CODIGO</label>
                  <input class="form-control" type="text" name="a_codigo" id="a_codigo" placeholder="solo numeros" pattern="[0-9]+" readonly>
                </div>

                <div class="form-group">
                  <label for="a_tercero">TERCERO</label>
                  <div class="form-inline">
                    <input type="number" name="a_tercero" id="a_tercero" placeholder="solo numeros" required readonly>
                  </div>
                </div>

                <div class="form-group">
                  <label for="a_tipo">RETENCIÓN</label>
                  <select class="form-control" name="a_tipo" id="a_tipo">
                    <?php
                      foreach ($list_ret as $tiporet) {
                    ?>
                        <option value="<?php echo ($tiporet[0]); ?>"><?php echo ($tiporet[1]); ?></option>
                    <?php
                      }
                     ?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="a_cia">COMPAÑIA</label>
                  <select class="form-control" name="a_cia" id="a_cia">
                    <?php
                      foreach ($list_empresa as $emp) {
                    ?>
                        <option value="<?php echo ($emp[0]); ?>"><?php echo ($emp[1]); ?></option>
                    <?php
                      }
                     ?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="a_concepto">CONCEPTO</label>
                  <div class="form-inline">
                    <input type="text" name="a_concepto" id="a_concepto"  required >
                  </div>
                </div>

                <div class="form-group">
                  <label for="a_codigo">BASE</label>
                  <input class="form-control" type="text" name="a_base" id="a_base"  required>
                </div>

                  <div class="form-group">
                  <label for="a_valor">VALOR(RETENCIÓN)</label>
                  <div class="form-inline">
                    <input type="text" name="a_valor" id="a_valor"  required >
                  </div>
                </div>


                <div class="form-group">
                  <label for="a_porcentaje">PORCENTAJE</label>
                  <div class="form-inline">
                    <input type="text" name="a_porcentaje" id="a_porcentaje"  required >%
                  </div>
                </div>
                <div class="form-group">
                  <label for="a_iva">IVA</label>
                  <div class="form-inline">
                    <input type="text" name="a_iva" id="a_iva"  required >
                  </div>
                </div>

                <div class="form-group">
                  <label for="a_ciudad">CIUDAD</label>
                  <select class="form-control" name="a_ciudad" id="a_ciudad">
                    <?php
                      foreach ($list_ciudad as $ciu) {
                    ?>
                        <option value="<?php echo ($ciu[0]); ?>"><?php echo ($ciu[1]); ?></option>
                    <?php
                      }
                     ?>
                  </select>
                </div>

                <div class="form-group">
                <label for="a_emision">FECHA EMISIÓN</label>
                <div class="form-inline">
                  <input type="date" name="a_emision" id="a_emision"  required >
                </div>
              </div>

                <div class="form-group">
                <label for="a_fechainicio">FECHA INICIAL</label>
                <div class="form-inline">
                  <input type="date" name="a_fechainicio" id="a_fechainicio"  required >
                </div>
              </div>


              <div class="form-group">
                <label for="a_fechafin">FECHA FINAL</label>
                <div class="form-inline">
                  <input type="date" name="a_fechafin" id="a_fechafin"  required >
                </div>
              </div>

            </div>

             <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">CERRAR</button>
               <button type="submit" class="btn btn-primary" id="b_actualizar" data-dismiss="modal">ACTUALIZAR</button>
             </div>
          </div>
        </div>
     </div>
  <!--fin modal-->



        <!--js-->
        <script type="text/javascript" src="../js/jquery-3.3.1.min.js"></script>
        <script type="text/javascript" src="../js/bootstrap.min.js"></script>
        <script type="text/javascript" src="../js/jquery.dataTables.js"></script>
        <script type="text/javascript" src="../js/dataTables.bootstrap4.min.js"></script>

    <script type="text/javascript">
      $(document).ready(function(){
        $("#importacion").DataTable({
         "ajax":{
                 "url":"../procesos/control.php?opc=28",
                 "method":"POST"
                },
           "columns":[
                     {"defaultContent":"<button class='editar btn btn-primary'><i class='fa fa-pencil' aria-hidden='true'></i></button><button class='eliminar btn btn-primary btn-danger'><i class='fa fa-trash' aria-hidden='true'></i></button>"},
                     {"data":'codigo'},
                     {"data":'codigo_carga'},
                     {"data":'id_tercero'},
                     {"data":'id_empresa_ret'},
                     {"data":'tipo_retencion'},
                     {"data":'concepto'},
                     {"data":'base_ret'},
                     {"data":'valor_ret'},
                     {"data":'porcentaje_ret'},
                     {"data":'iva'},
                     {"data":'cod_ciudad_ret'},
                     {"data":'fecha_emision'},
                     {"data":'fecha_inicial'},
                     {"data":'fecha_final'},
                     {"data":'fecha_carga'},
                     {"defaultContent":"<button class='editar btn btn-primary'><i class='fa fa-pencil' aria-hidden='true'></i></button><button class='eliminar btn btn-primary btn-danger'><i class='fa fa-trash' aria-hidden='true'></i></button>"}
                   ],
            "language":idioma
        });

         actualizar("#importacion tbody",$("#importacion").DataTable());
         eliminar("#importacion tbody",$("#importacion").DataTable());
      });


       var actualizar=function(tbody,table)
       {
           $(tbody).on("click","button.editar",function(){
           var datos=table.row($(this).parents("tr")).data();
           $("#a_codigo").val(datos.codigo);
           $("#a_tercero").val(datos.id_tercero);
           $("#a_base").val(datos.base_ret);
          $("#a_valor").val(datos.valor_ret);
          $("#a_emision").val(datos.fecha_emision);
           $("#a_porcentaje").val(datos.porcentaje_ret);
            $("#a_iva").val(datos.iva);
           $("#a_fechainicio").val(datos.fecha_inicial);
           $("#a_fechafin").val(datos.fecha_final);
           $("#a_cia option[value="+ datos.id_empresa_ret +"]").attr("selected",true);
           $("#a_concepto").val(datos.concepto);
           $("#a_ciudad option[value="+ datos.cod_ciudad_ret +"]").attr("selected",true);
           var tipo_deco=reemplazar(datos.tipo_retencion);
           $("#a_tipo option[value="+"'"+ tipo_deco +"'" +"]").attr("selected",true);
           $('#m_actualizar').modal('show');
         });
       }

       var eliminar=function(tbody,table)
       {
         $(tbody).on("click","button.eliminar",function(){
           var datos=table.row($(this).parents("tr")).data();
           var codigo=datos.codigo;
           var respuesta=confirm("Está seguro de eliminar la importacion "+datos.codigo);

           if(respuesta)
           {
             $.ajax({
             type:"POST",
             url:"../procesos/control.php?opc=30",
             data:"codigo="+codigo,
             success:function(){
             location.reload();
             }
           });
           }
         });
       }

       $("#b_eliminarcarga").click(function()
       {
         var codigo=$("#e_codigo").val();
          var respuesta=confirm("Está seguro de eliminar esta importacion");

           if(respuesta)
           {
             $.ajax({
             type:"POST",
             url:"../procesos/control.php?opc=31",
             data:"codigo="+codigo,
             success:function(){
             location.reload();
             }
           });
           }
         });


       $("#b_actualizar").click(function(){
        var codigo=$("#a_codigo").val();
         var tercero=$("#a_tercero").val();
         var base=$("#a_base").val();
         var valor=$("#a_valor").val();
         var porcentaje=$("#a_porcentaje").val();
         var iva=$("#a_iva").val();
         var ciudad=$("#a_ciudad").val();
         var concepto=$("#a_concepto").val();
         var inicio=$("#a_fechainicio").val();
         var fin=$("#a_fechafin").val();
         var empresa=$("#a_cia").val();
         var tipo=$("#a_tipo").val();
         var emision=$("#a_emision").val();



           $.ajax({
           type:"POST",
           url:"../procesos/control.php?opc=32",
           data:"codigo="+codigo+"&tercero="+tercero+"&base="+base+"&valor="+valor+"&porcentaje="+porcentaje+"&iva="+iva+"&ciudad="+ciudad+"&concepto="+concepto+"&empresa="+empresa+"&inicio="+inicio+"&fin="+fin+"&tipo="+tipo+"&emision="+emision,
           success:function(){
           location.reload();
           }
         });

       });

       function reemplazar(palabra)
       {
         if(palabra.indexOf("&aacute;")>-1)
         {
           palabra_deco=palabra.replace("&aacute;","á");
           return palabra_deco;
         }
         else if(palabra.indexOf("&Aacute;")>-1)
           {
             palabra_deco=palabra.replace("&Aacute;","Á");
             return palabra_deco;
           }
           else if(palabra.indexOf("&eacute;")>-1)
             {
               palabra_deco=palabra.replace("&eacute;","é");
               return palabra_deco;
             }
             else if(palabra.indexOf("&Eacute;")>-1)
               {
                 palabra_deco=palabra.replace("&Eacute;","É");
                 return palabra_deco;
               }
         else if(palabra.indexOf("&iacute;")>-1)
         {
           palabra_deco=palabra.replace("&iacute;","í");
           return palabra_deco;
         }
         else if(palabra.indexOf("&Iacute;")>-1)
           {
             palabra_deco=palabra.replace("&Iacute;","Í");
             return palabra_deco;
           }
           else if(palabra.indexOf("&oacute;")>-1)
             {
               palabra_deco=palabra.replace("&oacute;","ó");
               return palabra_deco;
             }
             else if(palabra.indexOf("&Oacute;")>-1)
               {
                 palabra_deco=palabra.replace("&Oacute;","Ó");
                 return palabra_deco;
               }
               else if(palabra.indexOf("&uacute;")>-1)
                 {
                   palabra_deco=palabra.replace("&uacute;","ú");
                   return palabra_deco;
                 }
                 else if(palabra.indexOf("&Uacute;")>-1)
                   {
                     palabra_deco=palabra.replace("&Uacute;","Ú");
                     return palabra_deco;
                   }
                   else if(palabra.indexOf("&ntilde;")>-1)
                     {
                       palabra_deco=palabra.replace("&ntilde;","ñ");
                       return palabra_deco;
                     }
                     else if(palabra.indexOf("&Ntilde;")>-1)
                       {
                         palabra_deco=palabra.replace("&Ntilde;","Ñ");
                         return palabra_deco;
                       }
                       else {
                         return palabra;
                       }
            }
    </script>

  </body>
</html>
