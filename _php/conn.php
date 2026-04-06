<?php
	include 'load_envi.php';

	date_default_timezone_set('Asia/Manila');
	$host = $_ENV['HOST'] ?? '';
	$user = $_ENV['USER'] ?? '';
	$pass = $_ENV['PASS'] ?? '';
	$data = $_ENV['DATABASE'] ?? '';

	date_default_timezone_set('Asia/Manila');
	$trans_appkey = date('mdYHis', time());
	$global_date  = date('Y-m-d H:i:s', time());
	
	$con  = mysqli_connect($host,$user,$pass,$data);

	if($con === false){
	    die("ERROR: Could not connect. " . mysqli_connect_error());
	}
?>