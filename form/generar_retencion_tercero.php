<?php session_start();
    if(!$_SESSION["usuario"])
    {
      header("location:../index.php");
    }
 ?>
<!DOCTYPE html>
<html lang="es">
  <head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">

    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link rel="stylesheet" href="../css/bootstrap.css">
   
    <title>GENERAR RETENCIÓN</title>
  </head>
  <body class="pt-5">
    <div class="container col-md-5 col-md-offset-5">
      <form class="formularios" action="../procesos/control.php?opc=35" method="post" target="_blank">
        <div class="form-group">
          <label for="nit">NIT</label>
          <div class="form-group">
            <input type="number" class="form-control" name="nit" id="nit" placeholder="TÚ NIT SIN DIGITO DE VERIFICACIÓN" required>
          </div>

          <div class="form-group">
            <label for="cia">COMPA&Ntilde;IA</label>
            <div class="form-group">
              <select class="form-control" name="cia" id="cia">
                <option value="" class="seleccion">SELECCIONA</option>
                <option value=""></option>
                <?php
                  foreach ($list_empresa as $emp) {
                ?>
                    <option value="<?php echo ($emp[0]); ?>"><?php echo ($emp[1]); ?></option>
                <?php
                  }
                 ?>
              </select>
            </div>

        </div>
        <div class="form-group">
          <label for="tipo">TIPO DE RETENCI&Oacute;N</label>
          <div class="form-group">
          <select class="form-control" name="tipo" id="tipo">
            <option value="" class="seleccion">SELECCIONA</option>
            <option value=""></option>
            <?php
              foreach ($list_ret as $tiporet) {
            ?>
                <option value="<?php echo ($tiporet[0]); ?>"><?php echo ($tiporet[1]); ?></option>
            <?php
              }
             ?>
          </select>
          </div>
        </div>

        <div class="form-group">
          <label for="fecha">A&Ntilde;O</label>
          <div class="form-group">

            <select class="form-control fecha" name="fecha" id="fecha">
              <option value="" class="seleccion">SELECCIONA</option>
              <?php
                $ano=date("Y");

                for($i=1;$i<=6;$i++)
                {
               ?>
              <option value="<?php echo $ano; ?>"><?php echo $ano; ?></option>
              <?php
                $ano=date("Y")-$i;
                }
               ?>
            </select>
          </div>

          <div class="form-group">
            <label for="archivo">ARCHIVOS</label>
            <div class="form-group">
              <select class="" name="archivo" id="archivo" disabled>
                <option value="" class="seleccion">SELECCIONA</option>
                <option value=""></option>
              </select>
            </div>

        <div>
          <button class="btn btn-success active" id="descargar" type="submit">DESCARGAR</button>
          <button class="btn btn-primary acive" type="reset">CANCELAR</button>
          <button class="btn btn-danger acive" id="btnsalir" type="button">SALIR</button>

        </div>

      </form>

    </div>

    <!--js-->
    <script type="text/javascript" src="../js/jquery-3.3.1.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap.min.js"></script>

    <script type="text/javascript">

  /* $('#fecha').focusin(function(){
    $('#fecha').children('.seleccion').remove();
  });*/

    $('#tipo').focusin(function(){
    $('#tipo').children('.seleccion').remove();
    });

    $('#cia').focusin(function(){
    $('#cia').children('.seleccion').remove();
    });

     $('#fecha').change(function(){
            var nit=$("#nit").val();
          var cia=$("#cia").val();
          var tipo=$("#tipo").val();
          var fecha=$("#fecha").val();


          
        if($('#fecha').val()!=="")
        {

          $('#archivo').empty();
          $.ajax({
          type:"POST",
          url:"../procesos/control.php?opc=34",
          data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
          success:function(resp){
              var inf=JSON.parse(resp);
              for(var i=0;i<inf['data'].length;i++)
              {

                var x = document.getElementById("archivo");
                var opt = document.createElement("option");
                opt.value =inf['data'][i].codigo;
                opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
                x.add(opt);

                }
            }
          });
            //$('#archivo').children('.seleccion').remove();
            $('#archivo').attr('disabled',false);

        }
     });


     $('#tipo').change(function(){
            var nit=$("#nit").val();
          var cia=$("#cia").val();
          var tipo=$("#tipo").val();
          var fecha=$("#fecha").val();


          
        if($('#fecha').val()!=="")
        {

          $('#archivo').empty();
          $.ajax({
          type:"POST",
          url:"../procesos/control.php?opc=34",
          data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
          success:function(resp){
              var inf=JSON.parse(resp);
              for(var i=0;i<inf['data'].length;i++)
              {

                var x = document.getElementById("archivo");
                var opt = document.createElement("option");
                opt.value =inf['data'][i].codigo;
                opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
                x.add(opt);

                }
            }
          });
            //$('#archivo').children('.seleccion').remove();
            $('#archivo').attr('disabled',false);

        }
     });

     $('#cia').change(function(){
            var nit=$("#nit").val();
          var cia=$("#cia").val();
          var tipo=$("#tipo").val();
          var fecha=$("#fecha").val();


          
        if($('#fecha').val()!=="")
        {

          $('#archivo').empty();
          $.ajax({
          type:"POST",
          url:"../procesos/control.php?opc=34",
          data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
          success:function(resp){
              var inf=JSON.parse(resp);
              for(var i=0;i<inf['data'].length;i++)
              {

                var x = document.getElementById("archivo");
                var opt = document.createElement("option");
                opt.value =inf['data'][i].codigo;
                opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
                x.add(opt);

                }
            }
          });
            //$('#archivo').children('.seleccion').remove();
            $('#archivo').attr('disabled',false);

        }
     });

/*
$('#fecha').keyup(function(){

var nit=$("#nit").val();
var cia=$("#cia").val();
var tipo=$("#tipo").val();
var fecha=$("#fecha").val();

if($('#fecha').val()!=="")
{

$('#archivo').empty();
$.ajax({
type:"POST",
url:"../procesos/control.php?opc=34",
data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
success:function(resp){
    var inf=JSON.parse(resp);
    for(var i=0;i<inf['data'].length;i++)
    {

      var x = document.getElementById("archivo");
      var opt = document.createElement("option");
      opt.value =inf['data'][i].codigo;
      opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
      x.add(opt);

      }
  }
});
  //$('#archivo').children('.seleccion').remove();
  $('#archivo').attr('disabled',false);

}
});



$('#tipo').keyup(function(){

var nit=$("#nit").val();
var cia=$("#cia").val();
var tipo=$("#tipo").val();
var fecha=$("#fecha").val();

if($('#fecha').val()!=="" && $('#tipo').val()!=="" && $('#cia').val()!=="")
{

$('#archivo').empty();
$.ajax({
type:"POST",
url:"../procesos/control.php?opc=34",
data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
success:function(resp){
    var inf=JSON.parse(resp);
    for(var i=0;i<inf['data'].length;i++)
    {

      var x = document.getElementById("archivo");
      var opt = document.createElement("option");
      opt.value =inf['data'][i].codigo;
      opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
      x.add(opt);

      }
  }
});
  //$('#archivo').children('.seleccion').remove();
  $('#archivo').attr('disabled',false);

}
});

$('#tipo').change(function(){

var nit=$("#nit").val();
var cia=$("#cia").val();
var tipo=$("#tipo").val();
var fecha=$("#fecha").val();

if($('#fecha').val()!=="" && $('#tipo').val()!=="" && $('#cia').val()!=="")
{

$('#archivo').empty();
$.ajax({
type:"POST",
url:"../procesos/control.php?opc=34",
data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
success:function(resp){
    var inf=JSON.parse(resp);
    for(var i=0;i<inf['data'].length;i++)
    {

      var x = document.getElementById("archivo");
      var opt = document.createElement("option");
      opt.value =inf['data'][i].codigo;
      opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
      x.add(opt);

      }
  }
});
  //$('#archivo').children('.seleccion').remove();
  $('#archivo').attr('disabled',false);

}
});

$('#cia').keyup(function(){

var nit=$("#nit").val();
var cia=$("#cia").val();
var tipo=$("#tipo").val();
var fecha=$("#fecha").val();

if($('#fecha').val()!=="" && $('#tipo').val()!=="" && $('#cia').val()!=="")
{

$('#archivo').empty();
$.ajax({
type:"POST",
url:"../procesos/control.php?opc=34",
data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
success:function(resp){
    var inf=JSON.parse(resp);
    for(var i=0;i<inf['data'].length;i++)
    {

      var x = document.getElementById("archivo");
      var opt = document.createElement("option");
      opt.value =inf['data'][i].codigo;
      opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
      x.add(opt);

      }
  }
});
  //$('#archivo').children('.seleccion').remove();
  $('#archivo').attr('disabled',false);

}
});

$('#cia').change(function(){

var nit=$("#nit").val();
var cia=$("#cia").val();
var tipo=$("#tipo").val();
var fecha=$("#fecha").val();

if($('#fecha').val()!=="" && $('#tipo').val()!=="" && $('#cia').val()!=="")
{

$('#archivo').empty();
$.ajax({
type:"POST",
url:"../procesos/control.php?opc=34",
data:"nit="+nit+"&cia="+cia+"&tipo="+tipo+"&fecha="+fecha,
success:function(resp){
    var inf=JSON.parse(resp);
    for(var i=0;i<inf['data'].length;i++)
    {

      var x = document.getElementById("archivo");
      var opt = document.createElement("option");
      opt.value =inf['data'][i].codigo;
      opt.text = "DESDE "+inf['data'][i].fecha_inicial+" HASTA "+inf['data'][i].fecha_final;
      x.add(opt);

      }
  }
});
  //$('#archivo').children('.seleccion').remove();
  $('#archivo').attr('disabled',false);

}
});*/

    $('#btnsalir').click(function(){
      <?php
      //session_start();
      if($_SESSION["usuario"])
      {
      session_destroy();
      }
      ?>
      window.open('../form/generar_retencion_tercero.php','_self').close();
      
   });
    </script>

  </body>
  <footer>
  </footer>
</html>
