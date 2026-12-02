<?php
$return="ERROR";
		$imageData="image/png,1234567890123456789012345678901234567890123456789012345678901234567890123456789012345678901234567890";
		$filteredData=substr($imageData, strpos($imageData, ",")+1);
		// Need to decode before saving since the data we received is already base64 encoded
		$unencodedData=$filteredData;
	
	// Save file. This example uses a hard coded filename for testing,
	$filename=date("YmdHis");
	$filename=$filename."_".rand(0,9999)."_".rand(0,9999);
	$filename=$filename.".png";
	$fp = fopen( "firmas/".$filename, "wb" );
	fwrite( $fp, $unencodedData);
	fclose( $fp );
	
	// store on the DB
	include_once 'connect.php';
	// Check connection
	if (mysqli_connect_errno())
  	{
  		echo "Failed to connect to MySQL: " . mysqli_connect_error();
		exit;
  	} else {
  		$result = mysqli_query($con,"INSERT INTO firma (filename) VALUES ('".$filename."')");
		$expireMargin=24*60*60;
		setcookie("locked","true",$expireMargin);
		$return="OK";
  	}
	mysqli_close($con);
print $return;
?>