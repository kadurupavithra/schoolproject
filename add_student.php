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

$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db,3307);

if(isset($_POST['add_student']))
    {
        $username=$_POST['name'];
        
        $user_email=$_POST['email'];
        
        $user_phone=$_POST['phone'];
        
        $user_password=$_POST['password'];

        $UserType="student";

        $sql="INSERT INTO user(
        Username,email, phone,UserType,password) VALUES 
        ('$username','$user_email', '$user_phone', '$UserType','$user_password')";

        $result=mysqli_query($data,$sql);

        if($result)
            {
                echo  " <script type='text/javascript'>
                 alert('Data Upload Success'); 
                </script>" ;
            }

            else
                {
                    echo "Upload Fail" ;
                }
    }

?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Admin Dashboard</title>

    <style type="text/css"> 

        label{
            display: inline-block;
            text_align: right;
            width: 100px;
            padding-top:10px;
            padding-bottom:10px;
        }

        .div_deg {
            background-color: skyblue;
            width: 400px;
            padding-top:70px;
            padding-bottom:70px;
        }
    </style>

	<?php
include 'admin_css.php';

?>
	
</head>
<body>

	<?php
	include 'admin_sidebar.php';
	?>

	<div class="content">
        <center>
		
		<h1>Add student</h1>

        <div class="div_deg"> 
            
        <form action="#"  method="POST">
            <div>
                <label>Username</label>
                <input type="text" name="name">
            </div>
       
             <div>
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div>
                <label>phone</label>
                <input type="number" name="phone">
            </div>

            <div>
                <label>Password</label>
                <input type="text" name="password">
            </div>

            <div>
                
                <input type="submit" class="btn btn-primary" name="add_student"  value="add_student">
            </div>


</form>


</div>


</center>

	</div>

</body>
</html>