<?php
$return="ERROR";
if (isset($GLOBALS["HTTP_RAW_POST_DATA"])) {
		// Get the data
		$imageData=$GLOBALS['HTTP_RAW_POST_DATA'];
	
		// Remove the headers (data:,) part.
		// A real application should use them according to needs such as to check image type
		$filteredData=substr($imageData, strpos($imageData, ",")+1);
		
		// Need to decode before saving since the data we received is already base64 encoded
		$unencodedData=base64_decode($filteredData);
	//echo "unencodedData".$unencodedData;
	
	// Save file. This example uses a hard coded filename for testing,
	// but a real application can specify filename in POST variable
	$filename=date("YmdHis");
	$filename=$filename."_".rand(0,9999)."_".rand(0,9999);
	$filename=$filename.".png";
	$fp = fopen( "../firmas/".$filename, "wb" );
	fwrite( $fp, $unencodedData);
	fclose( $fp );
	
	// store on the DB
	include_once '../connect.php';
	// Check connection
	if (mysqli_connect_errno())
  	{
  		echo "Failed to connect to MySQL: " . mysqli_connect_error();
		exit;
  	} else {
  		$result = mysqli_query($con,"INSERT INTO firma (filename, display) VALUES ('".$filename."','50')");
		$expireMargin=24*60*60;
		setcookie("locked","true",$expireMargin);
		$return="OK";
  	}
	mysqli_close($con);
}
print $return;
?>
