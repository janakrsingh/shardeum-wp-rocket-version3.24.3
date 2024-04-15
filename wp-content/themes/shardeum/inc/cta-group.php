<?php	

foreach($cta_group as $key=>$row){
	$btn = $row['cta_btn'];
	include('cta-btn.php'); 
}

$wrapped = false;
$cta_group = '';

?>