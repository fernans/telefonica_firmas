<!DOCTYPE html>
<?php
function curPageName() {
 return substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);
}
$prev=-1;
if(isset($_GET['prev'])) $prev=$_GET['prev'];
$service="XXX-XXX-XXX";  // private domain
//print $service;
$json = file_get_contents($service);
$json=substr($json, 3);
$obj = json_decode($json,false);
$list=$obj->Value;
$total=count($list);
//print $json;
//print "<p><br/></p>";
print "Previous Element Count: ".($prev+1);
print "<br/>";
print "Current Element Count:  ".$total;
print "<br/>";
print "<hr>New Elements: ".($total-($prev+1))."<br/>";


// store on the DB
include_once 'connect.php';
// Check connection
if (mysqli_connect_errno())
{
  	echo "Failed to connect to MySQL: " . mysqli_connect_error();
	exit;
} else {
	// process
	$ultimo=$prev;
	for ($i=($prev+1);$i<$total;$i++) {
		$item=$list[$i];
		// copy file to "firmas"
		$id=$item->Id;
		$signature=$item->Signature;
		$signature=str_replace("https:", "http:", $signature);
		$filename=$id.".jpg";
		$result = mysqli_query($con,"INSERT INTO firma (filename, display) VALUES ('".$filename."','9999')");
		if ($result==TRUE) {
			$file=file_get_contents($signature);
			$fp = fopen( "firmas/".$filename, "wb" );
			fwrite( $fp, $file);
			fclose( $fp );
			$result = mysqli_query($con,"UPDATE firma SET display=NULL WHERE filename='".$filename."'");
		}
		$ultimo=$i; // este es el nuevo ultimo
		// verbose
		print "<br/>";
		print $id;
		if ($result==TRUE) print " (*copied*)";
		print "<br/>";
		print $signature;
		print "<br/>";
		set_time_limit(0);
		flush();
	}
  	
}
// liberar (a displays) los agregados ahora
$r = mysqli_query($con,"UPDATE firma SET display=NULL WHERE display='9999'");
mysqli_close($con);
//print "<hr>All Elements:";
//var_dump($list);
?>
<html>
	<head>
		<script>
			function refresh() {
				document.location.href="<?php print curPageName(); ?><?php if ($ultimo>=0) print "?prev=".$ultimo; ?>";
			}
			clock=setTimeout(refresh,1000);
		</script>
	</head>
</html>