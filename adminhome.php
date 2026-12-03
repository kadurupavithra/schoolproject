<?php

session_start();

if(!isset($_SESSION['Username']))
{
    header("location:login.php");
    exit();
}
elseif(strtolower($_SESSION['UserType']) != 'admin')
{
    header("location:login.php");
    exit();
}

?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Admin Dashboard</title>

	<?php
include 'admin_css.php';

?>
	
</head>
<body>

	<?php
	include 'admin_sidebar.php';
	?>

	<div class="content">
		
		<h1>Admission Dashboard</h1>


	</div>

</body>
</html>