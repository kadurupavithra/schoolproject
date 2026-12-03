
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

if(isset($_POST['add_course']))
{
    $c_name = $_POST['course_name'];
    $c_description = $_POST['description'];
    $c_fees = $_POST['fees'];
    $c_duration = $_POST['duration'];

    $file = $_FILES['image']['name'];

    $dst="./image/".$file;

    $dst_db="image/".$file;

    move_uploaded_file($_FILES['image']['tmp_name'],$dst);

    $sql="INSERT INTO courses(course_name,description,fees,duration,image)
    VALUES('$c_name','$c_description','$c_fees','$c_duration','$dst_db')";

    $result=mysqli_query($data,$sql);

    if($result)
    {
        echo "<script type='text/javascript'>
        alert('Course Upload Success');
        </script>";
    }
    else
    {
        echo "Upload Fail: ".mysqli_error($data);
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <title>Admin Dashboard</title>

    <style type="text/css">

    .div_deg {
        background-color: skyblue;
        padding-top:70px;
        padding-bottom:70px;
        width:500px;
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

        <h1>Add Course</h1>
        <br><br>

        <div class="div_deg">

        <form action="#" method="POST" enctype="multipart/form-data">

        <div>
            <label>Course Name:</label>
            <input type="text" name="course_name">
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description"></textarea>
        </div>

        <br>

        <div>
            <label>Course Fees:</label>
            <input type="number" name="fees">
        </div>

        <br>

        <div>
            <label>Duration:</label>
            <input type="text" name="duration">
        </div>

        <br>

        <div>
            <label>Image:</label>
            <input type="file" name="image">
        </div>

        <br>

        <div>
            <input type="submit" name="add_course"
            value="Add Course" class="btn btn-primary">
        </div>

        </form>

        </div>

    </center>

    </div>

</body>
</html>
