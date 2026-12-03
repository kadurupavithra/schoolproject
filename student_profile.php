
<?php

session_start();

// Check student login
if(!isset($_SESSION['Username']))
{
    header("location:login.php");
    exit();
}
elseif(strtolower($_SESSION['UserType']) != 'student')
{
    header("location:login.php");
    exit();
}

// Database connection
$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db,3307);

if(!$data)
{
    die("Connection failed: ".mysqli_connect_error());
}

// Get logged-in student details
$username=$_SESSION['Username'];

$sql="SELECT id, Username, Email, Phone
      FROM user
      WHERE Username=? AND LOWER(UserType)='student'
      LIMIT 1";

$stmt=mysqli_prepare($data,$sql);

mysqli_stmt_bind_param($stmt,"s",$username);

mysqli_stmt_execute($stmt);

$result=mysqli_stmt_get_result($stmt);

$info=mysqli_fetch_assoc($result);

if(!$info)
{
    die("Student details not found");
}

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <title>My Profile</title>

    <?php include 'admin_css.php'; ?>

    <style>

    .content {
        margin-left: 220px;
        width: calc(100% - 220px);
        padding: 30px;
        box-sizing: border-box;
    }

    h1 {
        text-align: center;
        margin: 30px 0;
    }

    .profile_deg {
        background-color: skyblue;
        width: 400px;
        padding: 40px;
        margin: 30px auto;
        text-align: center;
    }

    .profile_deg p {
        font-size: 16px;
        margin: 20px;
    }

    </style>

</head>

<body>

    <!-- Student Sidebar -->
    <?php include 'student_sidebar.php'; ?>

    <div class="content">

        <h1>My Profile</h1>

        <div class="profile_deg">

            <h2>Student Details</h2>

            <p>
                <b>Username:</b>
                <?php echo htmlspecialchars($info['Username']); ?>
            </p>

            <p>
                <b>Email:</b>
                <?php echo htmlspecialchars($info['Email']); ?>
            </p>

            <p>
                <b>Phone:</b>
                <?php echo htmlspecialchars($info['Phone']); ?>
            </p>

            <a href="student_update_profile.php"
               class="btn btn-primary">
                Update Profile
            </a>

        </div>

    </div>

</body>
</html>
