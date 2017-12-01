<?php

   function GenerarCabeceraParteFrom($nombreFrom, $direccionFrom)
   {
      return("From: {$nombreFrom}<{$direccionFrom}>\r\nReply-To: {$direccionFrom}\r\n");
   }


	$textosEs = array(
								'TitMsjContacto' => '[ Mensaje contacto CUE ]',
								'MensajeDe' => 'Mensaje de',
								'EnvioOkPagErr' => 'Error al generar la página de respuesta, pero el mensaje ha sido enviado.',
								'EnvioErrPagErr' => 'Ocurrió un error enviando el mensaje y generando la página de error correspondiente. Por favor, envía tu mensaje directamente a la dirección info@cue-ifyouneed.org.');

	$textosEn = array(
								'TitMsjContacto' => '[ CUE contact message ] ]',
								'MensajeDe' => 'Message from ',
								'EnvioOkPagErr' => 'Error generating the page, but message was sent correctly.',
								'EnvioErrPagErr' => 'An error ocurred sending message and generating error page. Please try mailing your message to info@cue-ifyouneed.org');


	$destEs = "contacto_envio_";
	$destEn = "contact_send_";



   // Variables con el nombre y correo de CUE.
//    $nombreCUE = "CUE";
  $correoCUE = "info@cue-ifyouneed.org";
//	$correoCUE = "arrebato@gmail.com";



   // Variable que almacena el resultado de la operación.
   // en principio suponemos que fracasa.
   $resultOK = false;


   // Primero leemos los parámetros para tenerlos a mano.
   $correo = $_POST['txtCorreo'];
   $nombre = $_POST['txtNombre'];
   $texto = $_POST['txtMensaje'];
	 $idioma = $_POST['idioma'];



		// Seleccionamos los textos adecuados.
		if ($idioma == "en") {
			$textos = $textosEn;
			$dest = $destEn;
		}	else {
			$textos = $textosEs;
			$dest = $destEs;
		}



   // Creamos la cabecera común.
   $cabeceraComun ="MIME-Version: 1.0\r\n";
   $cabeceraComun .= "Content-type: text/html; charset=utf-8\r\n";

//    print "Formulario de contacto<br>";
//    print "Nombre: $nombre<br>";
//    print "Correo: $correo<br>";
//    print "Mensaje: $texto<br>";


//
  // Creamos el mensaje.
	$destinatario = $correoCUE;
	$asunto = utf8_encode($textos['TitMsjContacto']);

  $cuerpo= "{$texto['MensajeDe']} {$nombre}\n{$correo}\n{$texto}\n";

	// Parametr�zamos la cabecera.
	$cabecera = GenerarCabeceraParteFrom($nombre, $correo);

	// Lo env�amos.
	if(mail($destinatario, $asunto, $cuerpo, $cabecera))
	{
		$resultOK = true;
	}


  // Veamos qué ha pasado.
   if ($resultOK)
   {
			$resp = file_get_contents($dest . "ok.html");
      if ($resp == false) {
				print $textos['EnvioOkPagErr'];
			}
			else {
				print $resp;
			}
   }
   else
   {
			$resp = file_get_contents($dest . "error.html");
      if ($resp == false) {
				print $textos['EnvioErrPagErr'];
			}
			else {
				print $resp;
			}
   }
?>