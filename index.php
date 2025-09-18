
<?php include "header.php";?>
<?php include "navbar.php";?>
<?php 
if(isset($_GET['p'])){
	include "halaman/".$_GET['p'].".php";
  } else {
	include 'halaman/home.php';
  }
?>
        
<?php include "footer.php"; ?>