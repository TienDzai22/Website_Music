<?php
$con = mysqli_connect("localhost", "root", "", "hethongamnhac", 3307);
	if($con){
		date_default_timezone_set('Asia/Ho_Chi_Minh');
	}else{
		die();
	}

	function rutnganten($ten) {  
		if(strlen($ten)>20){

	    	$ten = substr($ten, 0,20)."...";
		}
		return $ten;
	}
?>