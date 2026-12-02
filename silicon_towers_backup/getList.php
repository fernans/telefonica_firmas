<?php
	$result=array();
	if (isset($_GET['display'])) {
		$display=$_GET['display'];
		// abrir conexion
		include_once 'connect.php';
		// Check connection
		if (mysqli_connect_errno())
	  	{
	  		echo "Failed to connect to MySQL: " . mysqli_connect_error();
			exit;
	  	} else {
	  		// eliminar los que tuviera asignados de antes
			$r = mysqli_query($con,"DELETE FROM firma WHERE display='".$display."'");
			if (isset($_GET['jefe'])) {
				// asignar 1 firma de jefe (display)
				$r = mysqli_query($con,"UPDATE firma SET display='".$display."' WHERE display='50' LIMIT 1");
			} else {
				// asignar nuevas firmas (max.10)
				$r = mysqli_query($con,"UPDATE firma SET display='".$display."' WHERE display IS NULL LIMIT 32");
			}
			// recuperar nombres de firmas asignados
	  		$r = mysqli_query($con,"SELECT * FROM firma WHERE display='".$display."'");
			while ($row=mysqli_fetch_array($r)) {
				$result[]=$row['filename'];
			}

	  	}
		// cerrar conexion
		mysqli_close($con);
	}
	print json_encode($result);
?>