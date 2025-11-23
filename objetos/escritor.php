<?php

class contrasena{



///////////////////////////////////////////funcion cuadricula /////////////////////////////////////
//---se le entrega un array y lo devuelve ordenado en una sola tabla.
function cuadricula($todas){

    $cuadricula = "<table align=''>";

///$todas = $leer->leercarpetas("public/");
//for($i=0;$i<sizeOf($todas);$i++){
 
//echo $todas[$i]."<br>";/////////////////////////--------------------------nuevo codigo
$numerodecarpetas = sizeof($todas);////numero de anuncios a tratar
$columnas = 15;                      ///columnas que quiero
$filascarpetas = $numerodecarpetas / $columnas;  /////filas sear la diferencia de el numero de anuncios por las coumnas 
$asum =0;                                        ///asum llevara el conteo del orden desendente asendente
for($i=0;$i<$filascarpetas;$i++){
   $cuadricula =$cuadricula."<tr>";
   
   for($j=0;$j < $columnas+1;$j++){
   
   
   $cuadricula =$cuadricula."<td>".$todas[$asum]."</td>";
   
      $asum ++;
   
   }
  $cuadricula =$cuadricula."</tr>";

}
//////////////////////---------------------------------
$cuadricula =$cuadricula."</tr></table>";

return $cuadricula;

}

////////////---------------------------------cuadricula con parametros para definir celdas y columnas ------------------------------------------------------------------
function cuadricula_2($todas,$columnas){

    $cuadricula = "<table align=''>";

///$todas = $leer->leercarpetas("public/");
//for($i=0;$i<sizeOf($todas);$i++){
 
//echo $todas[$i]."<br>";/////////////////////////--------------------------nuevo codigo
$numerodecarpetas = sizeof($todas);////numero de anuncios a tratar
$columnas = $columnas;                      ///columnas que quiero
$filascarpetas = $numerodecarpetas / $columnas;  /////filas sear la diferencia de el numero de anuncios por las coumnas 
$asum =0;                                        ///asum llevara el conteo del orden desendente asendente
for($i=0;$i<$filascarpetas;$i++){
   $cuadricula =$cuadricula."<tr>";
   
   for($j=0;$j < $columnas+1;$j++){
   
   
   $cuadricula =$cuadricula."<td>".$todas[$asum]."</td>";
   
      $asum ++;
   
   }
  $cuadricula =$cuadricula."</tr>";

}
//////////////////////---------------------------------
$cuadricula =$cuadricula."</tr></table>";

return $cuadricula;

}
///////////-----------------------------------------------------------------------------------------------------

//////////////////////////////////////////crear carpeta///////////////////////////////////////////
function producircarpeta($d){

$rs = @mkdir($d,0777);
if( $rs )
{

    // print success information
    echo 'was done!';
    echo '<br>folder: <a href="' . $folder . '">' . $folder . '</a>';
    echo '<br>dirPath: ' . $dirPath;

}else{
    
    // print error information
    echo 'an error was occurred. Attempting create folder';
    echo '<br>dirPath: ' . $dirPath;
    echo '<br>php_errormsg: ' . $php_errormsg;

}

}
//////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////borrar carpeta/////////////////////////////////////////
function borrarcarpeta($d){

//rmdir($d);

}
//////////////////////////////////////////////////////////////////////////////////////////////////
function borrararchivo($d){
//unlink($d);

}
/////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////metodo que se le pasa el parametro de la direccion donde se encuentra el dato y regresa su balor string
//////////////////////////////////////////////////////////////////////////////////////////
function leer($ddd){
$exite = file_exists($ddd);
if($exite){
$nombre_archivo = $ddd;
$gestor = fopen($nombre_archivo, "r");

if(filesize($nombre_archivo)==0){}else{
$contenido = fread($gestor, filesize($nombre_archivo));
}
fclose($gestor);

return $contenido;
}
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////se le pasan dos parametros y  los compara si son iguales en caracteres
///////////////////////////////////////////////////////////////////////////////////////////
function comparar($loqueEstaEscrito,$laContrase�a){
$cc =$laContrase�a;
if($cc == $loqueEstaEscrito){
print("la contrase�a escrita es correcta");
return true;
}else{
print ("No es la  contrase�a ");
print("la contrase�a escrita tiene ". strlen($loqueEstaEscrito)." caracteres  y  la contrase�a almasenada tiene ". strlen($cc). "caracteres");
return false;

}

}
///////////////////////////////////////////////////se pasan dos parametros y escribe sobre escribe//////////////////////////////////////////////////////
function escribir($dato_escribir,$directorio_dato){
$Direccion = $directorio_dato;
$exite = file_exists($Direccion); 

 if($exite){
  $abrir_escribir=fopen($Direccion,"w");
  fputs($abrir_escribir,$dato_escribir);
  fclose($abrir_escribir);
 }
 
}
////////////////////////////////////////////////////se pasan dos parametros y escrbe al final del archivo/////////////////////////////////////
function escribir_A($dato_escribir,$directorio_dato){
$Direccion = $directorio_dato;
$abrir_escribir=fopen($Direccion,"a");
fputs($abrir_escribir,$dato_escribir);
fclose($abrir_escribir);
}

//////////////////////////////////////////////////////////////////////////////////////////////////--------lector


///////////--------------borrar una carpeta con sus archivos 
function eliminarDir($carpeta)


{


foreach(glob($carpeta . "/*") as $archivos_carpeta)


{


///echo $archivos_carpeta;


 


if (is_dir($archivos_carpeta))


{


$this->eliminarDir($archivos_carpeta);


}


else


{


unlink($archivos_carpeta);


}


}


 


rmdir($carpeta);


}

//////////--------------borrar una carpeta con sus archivos



////////////////////////////////////se le entrega una direccion y un nombre para usarlo como post y regresa una lista con los contenidos
function leerdirlista($d,$post){
////////////////////////////////////////////acseso al direcctrorio a leer

    $direccionRegistro = $d;



   $dir = opendir($direccionRegistro);


   while ($elemento = readdir($dir))
  { 
   $nR = $nR + 1;
   $contenidoRegistro[$nR]= $elemento;
   
  }///fin wile

$lista = "<select name='".$post."' >";
$lista = $lista."<option>Escojer</option>";
  for($i=3;$i<sizeof($contenidoRegistro)+1;$i++){
  $lista = $lista."<option>".$contenidoRegistro[$i]."</option>";
  }///fin for
  $lista = $lista."</select>";

return $lista;
}///fin function leerdirlista
/////////////////////////////////////////////////////////////////////////function leerdir se le entrega un parametro con direccion y devuelve
////los elementos de un directorio en una matris

function leerdir($d){
////////////////////////////////////////////acseso al direcctrorio a leer

    $direccionRegistro = $d;



   $dir = opendir($direccionRegistro);


   while ($elemento = readdir($dir))
  { 
   $nR = $nR + 1;
   $contenidoRegistro[$nR]= $elemento;
   
  }///fin wile



return  $contenidoRegistro;
}///fin function leerdirlista

///-----------------------------------------------leerdir_A()--devuelve solo 5 elementos-------------------------------------
function leerdir_A($d,$n){
////////////////////////////////////////////acseso al direcctrorio a leer

    $direccionRegistro = $d;



   $dir = opendir($direccionRegistro);


   while ($elemento = readdir($dir))
  { 
   $nR = $nR + 1;
   $contenidoRegistro[$nR]= $elemento;
   if($nR>$n){
   break;
   }
   
  }///fin wile



return  $contenidoRegistro;
}///fin function leerdirlista

//------------------------funcion que cambia el orden de un array
function invertir_array($arry){

$numelementos=sizeof($arry);


for($i=0;$i<sizeof($arry);$i++){
    $newarray[$numelementos]=$arry[$i];
	
    $numelementos--;

}


return $newarray;

}
//-----------------------funcion que cambia el nombre de un array

///----------------------------------------------------------------------------------------
////////////////////////////////////////////////////////////////////////funcin que se le entrega una direccion y devuelve el contnetido en carpetas orientadas por un hiden
function leercarpetas($d){
////////////////////////////////////////////acseso al direcctrorio a leer

    $direccionRegistro = $d;



   $dir = opendir($direccionRegistro);


   while ($elemento = readdir($dir))
  { 
   $nR = $nR + 1;
   $contenidoRegistro[$nR]= $elemento;
   $numcontenidos = strlen($elemento);
   $punto = substr($elemento,$numcontenidos-4,1);
   $extencion = substr($elemento,$numcontenidos-4,4);
   $tLN = "5";
   if($punto=="."){

     if($extencion==".jpg" or $extencion==".png" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<img src='".$d."/".$elemento."' border='' name='cim".$ncarp."'   onLoad=".chr(34)."tama�oImg(".chr(39)."cim".$ncarp.chr(39).")".chr(34)." onClick=".chr(34)."agrandar_Img(".chr(39)."cim".$ncarp.chr(39).")".chr(34)." ><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";

     }  



     if($extencion==".txt" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".chr(34)."javascript:subminar(".chr(39).$elemento.chr(39).")".chr(34)."><img src='img/notas.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }

     if( $extencion==".mpg"){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".chr(34)."javascript:abrirPeli(".chr(39).$d."/".$elemento.chr(39).")".chr(34)."><img src='img/pelicula.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";

     }

     if($extencion==".php" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".chr(34)."javascript:subminar(".chr(39).$elemento.chr(39).")".chr(34)."><img src='img/peahpe.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }
     if($extencion==".htm" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".chr(34)."javascript:subminar(".chr(39).$elemento.chr(39).")".chr(34)."><img src='img/html.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }

     if($extencion==".dat" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".chr(34)."javascript:subminar(".chr(39).$elemento.chr(39).")".chr(34)."><img src='img/dat.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }
	 
	 if($extencion==".fla" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".chr(34)."javascript:subminar(".chr(39).$elemento.chr(39).")".chr(34)."><img src='img/puntofla.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }
	 
	 if($extencion==".swf" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".$elemento.")".chr(34)."><img src='img/puntoswf.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }
   
   if($extencion==".rar" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".$elemento."><img src='img/rar.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }

     
   if($extencion==".exe" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".$elemento."><img src='img/exe.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }
	 
	 if($extencion==".xls" ){
     $ncarp = $ncarp + 1;
     $carpetas[$ncarp]="<a href=".chr(34)."javascript:subminar(".chr(39).$elemento.chr(39).")".chr(34)."><img src='img/xls.jpg' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";



     }

  
   }else{
   $ncarp = $ncarp + 1;
   $carpetas[$ncarp]="<a href=".chr(34)."javascript:subminar(".chr(39).$elemento.chr(39).")".chr(34)."><img src='img/carpetamudo.png' border='' name='cc".$ncarp."' onclick=".chr(34)."subminar(".chr(39).$elemento.chr(39).")".chr(34)." onMouseOver=".chr(34)."engradarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)."onMouseOut=".chr(34)."achicarImg(".chr(39)."cc".$ncarp.chr(39).")".chr(34)." ></a><br><font color='#0000FF' size='".$tLN ."'>".$elemento."</font><br>";

   }
   
   
  }///fin wile
   
   $carpetas[0]="<input type= 'hidden' name='directorio' value=''><br>";


return  $carpetas;
}///fin function leerdirlista

/////////////////////////////////////////////////////////////////////////fin

//////////////////////---------------------------------------------------------------------------->>>>>>>>>>>>>>>>funcion de extraccion
///se le entrega como primer argumento una cadena , como segundo un separador y como tercero una caracter de finalizacion
///devuelve una cadena como resultado que es el valor requerido como ejemplo una etiqueta un atributo de una etiqueta html
///indicado como separador la misma etiqueta como cadena y el final del caracter del valor del argumento de esta
//////////////////////----------------------------------------------------------------------------->>>>>>>>>>>>>>>
function extraerPalabraValor($cadena,$separador,$caracter){
$extraccion = explode($separador,$cadena);

  for($i=0;$i<strlen($extraccion[1]);$i++){
  $uniendo = substr($extraccion[1],$i,1).substr($extraccion[1],$i+1,1);
    if($uniendo==$caracter){
	  break;
	}
	$palabraAretornar = $palabraAretornar.substr($extraccion[1],$i,1);
	
  }//fin for
  return $palabraAretornar;
  //return $extraccion[1];
}

///////////////////////--------------------------------------------------------------------------<<<<<<<<<<<<<<<<<
//////////////////-----------------------------------------funcion imgrecorte hace un recorte de cuadrado empezando desde el centro de la imagen
function imgrecorte($origen,$destino,$tama�o,$widthrecorte,$heightrecorte){
$ruta_imagen    = $origen;
$ancho_recorte  = 400;
$alto_recorte   = 400;
$percent = $tama�o;

$info_fuente    = getimagesize($ruta_imagen);
list($width, $height) = getimagesize($ruta_imagen);
$ancho_recorte  = $widthrecorte;
$alto_recorte   = $heightrecorte;


$tipo_mime      = $info_fuente['mime'];
 
$recurso_fuente = imagecreatefromjpeg($ruta_imagen);
 
$centro_x       = round($info_fuente[0] / 2);
$centro_y       = round($info_fuente[1] / 2);
$x_recorte      = $centro_x - ($ancho_recorte / 2);
$y_recorte      = $centro_y - ($alto_recorte / 2);
 
 
$recurso_copia  = imagecreatetruecolor($ancho_recorte, $alto_recorte);
 
imagecopyresampled($recurso_copia, 
                   $recurso_fuente, 
                   0,
                   0,
                   $x_recorte, $y_recorte,
                   $ancho_recorte, $alto_recorte, 
                   $ancho_recorte, $alto_recorte);
 
 
//header('Content-type: ' . $tipo_mime);
imagejpeg($recurso_copia, $destino, 100);
imagedestroy($recurso_copia);
imagedestroy($recurso_fuente);
}
///----
function redimensionar_jpeg($img_original, $img_nueva, $img_nueva_calidad)
{ 
	// crear una imagen desde el original 
	$img = ImageCreateFromJPEG($img_original); 
	// crear una imagen nueva 
	
	//matris que devuelve el ancho y el alto de la imagen
list($width, $height) = getimagesize($img_original);
$percent = 2;
//comprobacion del ancho que sea m



///////////////////--------------------------------------------------


$img_nueva_anchura = $width;
$img_nueva_altura =$height;

if($img_nueva_anchura<400){

$diftama�ow=400-$img_nueva_anchura;

$width=$width+$percent*$diftama�ow;

$diferenciaLargodeAncho =  $height/$width;

$height=$diferenciaLargodeAncho * $width;

$img_nueva_anchura=$width;
$img_nueva_altura=$height;

}

if($img_nueva_altura<600){
$diftama�oh=600-$img_nueva_altura;
$diferenciadelargo =  $width/$height;

//$height=$height+$percent*$diftama�oh;
$height=$height+$diftama�oh+50;
$width=$diferenciadelargo*$height;

$img_nueva_anchura=$width;
$img_nueva_altura=$height;

}

	$thumb = imagecreatetruecolor($img_nueva_anchura,$img_nueva_altura); 
	// redimensiona la imagen original copiandola en la imagen 
	ImageCopyResized($thumb,$img,0,0,0,0,$img_nueva_anchura,$img_nueva_altura,ImageSX($img),ImageSY($img)); 
 	// guardar la nueva imagen redimensionada donde indicia $img_nueva 
	ImageJPEG($thumb,$img_nueva,$img_nueva_calidad);
	ImageDestroy($img);
}
//----------------------------------------------------------------
//////////////-------------------------------------------------------------------------------------------------------------------------
////-------------------------------------------------------------------------------------------------------------------------------------------

}////fin de la clase
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

?>