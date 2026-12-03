<?php

session_start();
error_reporting(0);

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

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

$data = mysqli_connect($host, $user, $password, $db, 3307);

if($_GET['teacher_id'])
    {   
        $t_id=$_GET['teacher_id'];
        $sql="SELECT * FROM teacher WHERE id ='$t_id'";
        $result=mysqli_query($data,$sql);

        $info=$result->fetch_assoc();
    }

    if(isset($_POST['Update_teacher']))
        {

           $id=$_POST['id'];       

           $t_name=$_POST['name'];
           $t_des=$_POST['description'];

           $file=$_FILES['image']['name'];

           $dst="./image/".$file;

           $dst_db="image/".$file;

           move_uploaded_file($_FILES['image']['tmp_name'],$dst);

            if($file) {
            $sql2 = "UPDATE teacher SET name='$t_name',
            description='$t_des', image='$dst_db'
            WHERE id='$id'";
            }
            else{
                    $sql2 = "UPDATE teacher SET name='$t_name',
            description='$t_des'
            WHERE id='$id'";
            }
            
            }

           $result2=mysqli_query($data,$sql2);

           if($result2)
            {
                echo "Update Successfully";

                // header("refresh:2;url=view_teacher.php");
            }

            else
            {
                echo "Update Failed: " . mysqli_error($data);
            }

        }


?>

<style type="text/css">
    label
    {
        display:inline-block;
        width:150px;
        text-align: right;
        padding-top: right;
        padding-bottom: 10px;

    }

    .form_deg
    {
        background-color: skyblue;
        width: 600px;
        padding-top:70px;
        padding-bottom:70px;
    }


</style>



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
        <center>
		
		<h1>Upadate Teacher Data</h1> <br>
      
        <form class="form_deg" action="admin_update_teacher.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?php echo "{$info['id']}" ?>" >

         <div>

             <label> Teacher Name</label>
             <input type="text" name="name" value="<?php echo "{$info['name']}" ?>" >

	    </div>

          <div>

             <label> About teacher</label>
             <textarea name="description" rows="3">

                <?php echo"{$info['description']}" ?> 
            </textarea>

	        </div>
            <div>

             <label> Teacher Old Image</label>
             <img width="100px" height="100px"   src="<?php echo"{$info['image']}" ?>
">

	    </div>
        <div>

             <label>  Choose Teacher New Image</label>
             <input type="file" name="image">

	    </div>
        <div>
            <input type="submit" name="Update_teacher"  class="btn btn-success">

        </div>


</center>

	</div>

</body>
</html>