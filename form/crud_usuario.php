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
    <title>USUARIOS</title>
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
          <h2 class="text-center">GESTIÓN DE USUARIOS</h2>
        </div>

        <div class="col-md-8 col-md-offset-2">
        <h1>
        <a href="../form/menu_admin.php" class="btn btn-default"><i class="fa fa-home" aria-hidden="true"></i>&nbsp;INICIO</a>
        <a href="#m_agregar" class="btn btn-primary pull-right menu" data-toggle="modal"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;Nueva Usuario</a>
        </h1>
       </div>

        <div class="table-responsive">
          <table id="usuario" class="table table-bordered table-hover table-striped">

            <thead>
              <tr>
                <th>CODIGO</th>
                <th>PASSWORD</th>
                <th>PERFIL</th>
                <th></th>
              </tr>
            </thead>

            <tbody>

            </tbody>


            <tfoot>
              <tr>
                <th>CODIGO</th>
                <th>PASSWORD</th>
                <th>PERFIL</th>
                <th></th>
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
             <h4 class="modal-tittle">AGREGAR USUARIO</h4>
             <button tyle="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
           </div>
           <div class="modal-body">
             <div class="form-group ui-front">
               <label>USUARIO</label>
               <input type="text" name="g_usuario" id="g_usuario">
             </div>
             <div class="form-group">
               <label>PASSWORD</label>
               <input type="password" name="g_pass" id="g_pass">
             </div>
             <div class="form-group">
               <label>PERFIL</label>
               <select name="g_perfil" id="g_perfil">
                 <option value="usuario">Usuario</option>
                 <option value="administrador">Administrador</option>
               </select>
             </div>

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
              <h4 class="modal-tittle">ACTUALIZAR USUARIO</h4>
              <button tyle="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
              <div class="form-group ui-front">
                <label>USUARIO</label>
                <input type="text" name="a_usuario" id="a_usuario" readonly>
              </div>
              <div class="form-group">
                <label>PASSWORD</label>
                <input type="password" name="a_pass" id="a_pass">
              </div>
              <div class="form-group">
                <label>PERFIL</label>
                <select name="a_perfil" id="a_perfil">
                  <option value="usuario">Usuario</option>
                  <option value="administrador">Administrador</option>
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
        $("#usuario").DataTable({
         "ajax":{
                 "url":"../procesos/control.php?opc=39",
                 "method":"POST"
                },
           "columns":[
                     {"type":"num","data":'usuario'},
                     {"data":'password'},
                     {"data":'perfil'},
                     {"defaultContent":"<button class='editar btn btn-primary'><i class='fa fa-pencil' aria-hidden='true'></i>Editar</button><button class='eliminar btn btn-primary btn-danger'><i class='fa fa-trash' aria-hidden='true'></i>Eliminar</button>"}
                   ],
            "language":idioma
        });

         actualizar("#usuario tbody",$("#usuario").DataTable());
         eliminar("#usuario tbody",$("#usuario").DataTable());
      });

      $("#b_guardar").click(function(){

        var usuario=$("#g_usuario").val();
        var password=$("#g_pass").val();
        var perfil=$("#g_perfil").val();

          $.ajax({
          type:"POST",
          url:"../procesos/control.php?opc=38",
          data:"usuario="+usuario+"&contrasena="+password+"&perfil="+perfil,
          success:function(){
          location.reload();
          }
        });

      });

       var actualizar=function(tbody,table)
       {
         $(tbody).on("click","button.editar",function(){
           var datos=table.row($(this).parents("tr")).data();
           $("#a_usuario").val(datos.usuario);
           $("#a_pass").val(datos.password);
           $("#a_perfil option[value="+ datos.perfil +"]").attr("selected",true);
           $('#m_actualizar').modal('show');
         });
       }

       var eliminar=function(tbody,table)
       {
         $(tbody).on("click","button.eliminar",function(){
           var datos=table.row($(this).parents("tr")).data();
           var usuario=datos.usuario;
           var respuesta=confirm("Está seguro de eliminar el usuario "+datos.usuario);

           if(respuesta)
           {
             $.ajax({
             type:"POST",
             url:"../procesos/control.php?opc=41",
             data:"usuario="+usuario,
             success:function(){
             location.reload();
             }
           });
           }
         });
       }

       $("#b_actualizar").click(function(){

         var usuario=$("#a_usuario").val();
         var password=$("#a_pass").val();
         var perfil=$("#a_perfil").val();

           $.ajax({
           type:"POST",
           url:"../procesos/control.php?opc=40",
           data:"usuario="+usuario+"&contrasena="+password+"&perfil="+perfil,
           success:function(){
           location.reload();
           }
         });

       });

    </script>

  </body>
</html>
