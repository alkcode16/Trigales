<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Editar TRIGALES DE ORO</title>
	<link rel="icon" type="image/png" href="../logo 2016.png">
	<link rel="stylesheet" href="../css/bootstrap.min.css">
	<link rel="stylesheet" href="../css/bootstrap.css">
	<script>
		function soloNumeros(e) {
			key = e.keyCode || e.which;
			teclado = String.fromCharCode(key);
			numeros = "1234567890";
			especiales = "8-37-38-46"; //array
			teclado_especial = false;

			for (var i in especiales) {
				if (key == especiales[i]) {
					teclado_especial = true;
				}
			}

			if (numeros.indexOf(teclado) == -1 && !teclado_especial) {
				return false;

			}
		}

		function myFunction() {
			if (confirm("¿Seguro que quere volver al Menú?")) {
				location.href = '../Menu2.php';
			} else {

			}
			document.getElementById("demo").innerHTML = txt;
		}
	</script>
	  <style>
    body {
      background-color: #121417;
      color: #e9ecef;
    }
    .card-dark-custom {
      background-color: #1b1e22;
      border: 1px solid #2c3136;
    }
    .form-control:focus {
      border-color: #ffc107;
      box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.2);
    }
    .uppercase-input {
      text-transform: uppercase;
    }

	th,td{
		color: white;
	}
  </style>

</head>

<body>
	<nav class="navbar navbar-dark bg-dark">
		<div class="container">
			<div class="navbar-header">
				<a class="navbar-brand" href="#">TRIGALES DE ORO</a>
			</div>
		</div>
	</nav>
	<div class="container">
		<div class="row">