<?php

try {

  $conexion=new PDO('mysql:host=localhost;dbname=dbx2z09zapnqgb','uwog62srzd93j','Uro$l1uIgsb4ZPMHiCFA');
  $conexion-> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  $conexion->exec("set character set utf8");




}
catch (\Exception $e) {
  echo "Fallo la Conexion Error:".$e->Getmessage();
  die();
}

 ?>
