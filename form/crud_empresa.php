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
    <title>EMPRESAS</title>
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
          <h2 class="text-center">GESTIÓN DE EMPRESAS</h2>
        </div>

        <div class="col-md-7 col-md-offset-2">
        <h1>
        <a href="../form/menu_admin.php" class="btn btn-default"><i class="fa fa-home" aria-hidden="true"></i>&nbsp;INICIO</a>
        <a href="#m_agregar" class="btn btn-primary pull-right menu" data-toggle="modal"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;Nueva empresa</a>
        </h1>
       </div>

        <div class="table-responsive">
          <table id="empresa" class="table table-bordered table-hover table-striped">

            <thead>
              <tr>
                <th>CODIGO</th>
                <th>NIT</th>
                <th>DIGITO</th>
                <th>NOMBRE</th>
                <th>DIRECCIÓN</th>
                <th>CIUDAD</th>
                <th>DEPTO</th>
                <th>ACCIONES</th>
              </tr>
            </thead>

            <tbody>

            </tbody>


            <tfoot>
              <tr>
                <th>CODIGO</th>
                <th>NIT</th>
                <th>DIGITO</th>
                <th>NOMBRE</th>
                <th>DIRECCIÓN</th>
                <th>CIUDAD</th>
                <th>DEPTO</th>
                <th>ACCIONES</th>
              </tr>
            </tfoot>

          </table>


      </div>

    </div>

<!--inicio modal-->
    <div class="modal fade" id="m_agregar">
       <div class="modal-dialog">
         <div class="modal-content">
           <div class="modal-header">
             <h4 class="modal-tittle">AGREGAR EMPRESA</h4>
             <button tyle="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
           </div>
           <div class="modal-body">
            <form class="form-horizontal"  id="formulario">

              <div class="form-group">
               <label for="codigo">CODIGO</label>
               <input class="form-control" type="number" name="g_codigo" id="g_codigo"  placeholder="solo numeros" required>
             </div>

             <div class="form-group">
               <label for="nit">NIT</label>
               <div class="form-inline">
                 <input type="number" name="g_nit" id="g_nit" placeholder="solo numeros" required>-<input type="number" name="g_digito" id="g_digito">
               </div>
             </div>

             <div class="form-group">
               <label for="nombre">NOMBRE</label>
               <input class="form-control" type="text" name="g_nombre" id="g_nombre" maxlength="50" placeholder="solo letras" pattern="[A-Za-z]+"  required>
             </div>

             <div class="form-group">
               <label for="direccion">DIRECCIÓN</label>
               <input class="form-control" type="text" name="g_direccion" id="g_direccion"  placeholder="solo letras" max="50" required>
             </div>

             <div class="form-group">
               <label for="codigo">MUNICIPIO</label>
               <select class="form-control" name="g_municipio" id="g_municipio">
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
               <label for="codigo">DEPARTAMENTO</label>
               <select class="form-control" name="g_departamento" id="g_departamento">
                 <?php
                   foreach ($list_depto as $depto) {
                 ?>
                     <option value="<?php echo $depto[0] ?>"><?php echo $depto[1] ?></option>
                 <?php
                   }
                  ?>
               </select>
             </div>

          </form>
           </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">CERRAR</button>
              <button type="submit" class="btn btn-primary" id="b_guardar" data-dismiss="modal">GUARDAR</button>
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
              <h4 class="modal-tittle">ACTUALIZAR EMPRESA</h4>
              <button tyle="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
              <div class="form-group ui-front">

                <div class="form-group">
                  <label for="codigo">CODIGO</label>
                  <input class="form-control" type="number" name="a_codigo" id="a_codigo" placeholder="solo numeros"  required>
                </div>

                <div class="form-group">
                  <label for="nit">NIT</label>
                  <div class="form-inline">
                    <input type="number" name="a_nit" id="a_nit" placeholder="solo numeros" required readonly>-<input type="number" name="digito" id="a_digito">
                  </div>
                </div>

                <div class="form-group">
                  <label for="nombre">NOMBRE</label>
                  <input class="form-control" type="text" name="a_nombre" id="a_nombre" maxlength="50" placeholder="solo letras" pattern="[A-Za-z]+"  required>
                </div>

                <div class="form-group">
                  <label for="direccion">DIRECCIÓN</label>
                  <input class="form-control" type="text" name="a_direccion" id="a_direccion"  placeholder="solo letras" max="50" required>
                </div>

                <div class="form-group">
                  <label for="codigo">MUNICIPIO</label>
                  <select class="form-control" name="a_municipio" id="a_municipio">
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
                  <label for="codigo">DEPARTAMENTO</label>
                  <select class="form-control" name="a_departamento" id="a_departamento">
                    <?php
                      foreach ($list_depto as $depto) {
                    ?>

                        <option value="<?php echo $depto[0] ?>"><?php echo $depto[1] ?></option>
                    <?php
                      }
                     ?>
                  </select>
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
        $("#empresa").DataTable({
         "ajax":{
                 "url":"../procesos/control.php?opc=23",
                 "method":"POST"
                },
           "columns":[
                     {"data":'codigo'},
                     {"data":'nit'},
                     {"data":'digito'},
                     {"data":'nombre'},
                     {"data":'direccion'},
                     {"data":'codmunicipio'},
                     {"data":'coddepto'},
                     {"defaultContent":"<button class='editar btn btn-primary'><i class='fa fa-pencil' aria-hidden='true'></i>Editar</button><button class='eliminar btn btn-primary btn-danger'><i class='fa fa-trash' aria-hidden='true'></i>Eliminar</button>"}
                   ],
            "language":idioma
        });

         actualizar("#empresa tbody",$("#empresa").DataTable());
         eliminar("#empresa tbody",$("#empresa").DataTable());
      });

      $("#b_guardar").click(function(){
       var codigo=$("#g_codigo").val();
        var nit=$("#g_nit").val();
        var nombre=$("#g_nombre").val();
        var digito=$("#g_digito").val();
        var direccion=$("#g_direccion").val();
        var municipio=$("#g_municipio").val();
        var departamento=$("#g_departamento").val();

          $.ajax({
          type:"POST",
          url:"../procesos/control.php?opc=22",
          data:"nit="+nit+"&nombre="+nombre+"&digito="+digito+"&codigo="+codigo+"&municipio="+municipio+"&departamento="+departamento+"&direccion="+direccion,
          success:function(){
          location.reload();
          }
        });

      });

       var actualizar=function(tbody,table)
       {
         $(tbody).on("click","button.editar",function(){
           var datos=table.row($(this).parents("tr")).data();
           $("#a_nit").val(datos.nit);
           $("#a_digito").val(datos.digito);
           var nom_deco=reemplazar(datos.nombre);
           $("#a_nombre").val(nom_deco);
           $("#a_codigo").val(datos.codigo);
           $("#a_direccion").val(datos.direccion);

           $("#a_municipio option[value="+ datos.codmunicipio +"]").attr("selected",true);
           $("#a_departamento option[value="+ datos.coddepto +"]").attr("selected",true);
           $('#m_actualizar').modal('show');
         });
       }

       var eliminar=function(tbody,table)
       {
         $(tbody).on("click","button.eliminar",function(){
           var datos=table.row($(this).parents("tr")).data();
           var nit=datos.nit;
           var respuesta=confirm("Está seguro de eliminar la empresa "+datos.nombre);

           if(respuesta)
           {
             $.ajax({
             type:"POST",
             url:"../procesos/control.php?opc=25",
             data:"nit="+nit,
             success:function(){
             location.reload();
             }
           });
           }
         });
       }

       $("#b_actualizar").click(function(){
        var codigo=$("#a_codigo").val();
         var nit=$("#a_nit").val();
         var nombre=$("#a_nombre").val();
         var digito=$("#a_digito").val();
         var direccion=$("#a_direccion").val();
         var municipio=$("#a_municipio").val();
         var departamento=$("#a_departamento").val();

           $.ajax({
           type:"POST",
           url:"../procesos/control.php?opc=24",
           data:"nit="+nit+"&nombre="+nombre+"&digito="+digito+"&codigo="+codigo+"&municipio="+municipio+"&departamento="+departamento+"&direccion="+direccion,
           success:function(){
             location.reload();
           }
         });

       });

       function reemplazar(palabra)
       {
         var sw=0;
         var palabra_deco=palabra;

         while(sw<=0)
         {
         if(palabra_deco.indexOf("&aacute;")>-1)
         {
           palabra_deco=palabra_deco.replace("&aacute;","á");

         }
         else if(palabra_deco.indexOf("&Aacute;")>-1)
           {
             palabra_deco=palabra_deco.replace("&Aacute;","Á");

           }
           else if(palabra_deco.indexOf("&eacute;")>-1)
             {
               palabra_deco=palabra_deco.replace("&eacute;","é");

             }
             else if(palabra_deco.indexOf("&Eacute;")>-1)
               {
                 palabra_deco=palabra_deco.replace("&Eacute;","É");

               }
         else if(palabra_deco.indexOf("&iacute;")>-1)
         {
           palabra_deco=palabra_deco.replace("&iacute;","í");

         }
         else if(palabra_deco.indexOf("&Iacute;")>-1)
           {
             palabra_deco=palabra_deco.replace("&Iacute;","Í");

           }
           else if(palabra_deco.indexOf("&oacute;")>-1)
             {
               palabra_deco=palabra_deco.replace("&oacute;","ó");

             }
             else if(palabra_deco.indexOf("&Oacute;")>-1)
               {
                 palabra_deco=palabra_deco.replace("&Oacute;","Ó");

               }
               else if(palabra_deco.indexOf("&uacute;")>-1)
                 {
                   palabra_deco=palabra_deco.replace("&uacute;","ú");

                 }
                 else if(palabra_deco.indexOf("&Uacute;")>-1)
                   {
                     palabra_deco=palabra_deco.replace("&Uacute;","Ú");

                   }
                   else if(palabra_deco.indexOf("&ntilde;")>-1)
                     {
                       palabra_deco=palabra_deco.replace("&ntilde;","ñ");

                     }
                     else if(palabra_deco.indexOf("&Ntilde;")>-1)
                       {
                         palabra_deco=palabra_deco.replace("&Ntilde;","Ñ");

                       }
                       else {
                         sw=1;
                       }
                     console.log(palabra_deco);
                  }
                 return palabra_deco;
          }


        </script>

  </body>
</html>
