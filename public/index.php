<?php
    require_once('functions.php');
    $name = $pass = $status = "";
    $bim1 = $bim2 = $bim3 = $bim4 = $sum = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 03 - Single Page Processing</title>
    <!-- JavaScript & CSS libs-->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="container">
    <section class="jumbotron center-text">
        <h1 class="bold"><i class="fas fa-sticky-note"></i> Ejercicio 03</h1>
        <h3>Single Page Processing</h3>
    </section>

    <section class="forms">
        <form action="index.php" method="post">
			<dl>
				<dt>
                    Alumno:&nbsp;&nbsp;
				    <input type="text" name="name" value="Ian">
                </dt>
			</dl>
			<dl>
				<dt>
                    Nota IB:&nbsp;&nbsp;&nbsp;
				    <input type="number" name="bim1" value="100">
                </dt>
			</dl>
            <dl>
				<dt>
                    Nota IIB:&nbsp;&nbsp;
				    <input type="number" name="bim2" value="100">
                </dt>
			</dl>
            <dl>
				<dt>
                    Nota IIIB:&nbsp;
				    <input type="number" name="bim3" value="100">
                </dt>
			</dl>
            <dl>
				<dt>
                    Nota IVB:
				    <input type="number" name="bim4" value="100">
                </dt>
			</dl>
            <p class="top-space"></p>
			<div id="operations">
				<button type="submit" class="btn btn-success">
                <i class="fas fa-graduation-cap">Procesar notas de alumno</i> 
				</button>
			</div>
		</form>
	</section> 
    
    <!-- TABLE -->
    <p class="top-space"></p>
    <div class="table-responsive">
		<table class="table">
			<tr>
				<th class="center-text">Nombre</th>
				<th class="center-text">IB</th>
                <th class="center-text">IIB</th>
                <th class="center-text">IIIB</th>
                <th class="center-text">IVB</th>
                <th class="center-text">Promedio</th>
                <th class="center-text">Aprobó / Reprobó</th>
                <th class="center-text">Status</th>
			</tr>
			<?php 
                if (is_post_request()) {
                    $name = $_POST['name'];
                    $bim1 = $_POST['bim1'];
                    $bim2 = $_POST['bim2'];
                    $bim3 = $_POST['bim3'];
                    $bim4 = $_POST['bim4'];
                    $sum = $bim1 + $bim2 + $bim3 + $bim4;
                    $pass = (average($sum)>61)? "Aprobó" : "Reprobó";
                } 
            ?>
            <tr>
                <td class="center-text"><?php echo $name;?></td>
                <td class="center-text"><?php echo $bim1;?></td>
                <td class="center-text"><?php echo $bim2;?></td>
                <td class="center-text"><?php echo $bim3;?></td>
                <td class="center-text"><?php echo $bim4;?></td>
                <td class="center-text"><?php echo average($sum);?></td>
                <td class="center-text"><?php echo $pass;?></td>
                <td class="center-text"><?php echo status_grade(average($sum));?></td>
            </tr>
		</table> 
        <p class="top-space"></p>
</body>
</html>
