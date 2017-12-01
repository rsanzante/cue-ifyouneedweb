<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <title>If you need a CUE...</title>
  <meta name="GENERATOR" content="Quanta Plus" />
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="KEYWORDS" content="CUE, improvisation" />
	<link rel="shortcut icon" href="favicon.ico" />
  <link rel="stylesheet" type="text/css" href="portada.css" />
	<script type="text/javascript" src="lib/mootools.js"> </script>
	<script type="text/javascript" src="lib/mootools-extras.js"> </script>
	<script type="text/javascript" src="iepngfix.js"> </script>
</head>
<body>
<?php


function detectarIdioma(){
 //revisamos cabecera HTTP_ACCEPT_LANGUAGE
	$idiomas = explode(";", $_SERVER['HTTP_ACCEPT_LANGUAGE']);
 	return substr($idiomas[0], 0, 2);
}

if (detectarIdioma() == "en" ) {
	print '<a href="next.html" style="text-align: center"><img id="logoC" src="img/logo-exterior.peq.png" alt="If you need a cue... CUE"/></a>';
} else {
	print '<a href="proximo.html" style="text-align: center"><img id="logoC" src="img/logo-exterior.peq.png" alt="If you need a cue... CUE"/></a>';
}

?>
</body>
</html>
