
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

if(!$data)
{
    die("Connection failed: ".mysqli_connect_error());
}

// Get student ID
if(!isset($_GET['id']))
{
    header("location:view_student.php");
    exit();
}

$id=(int)$_GET['id'];

// Fetch student details
$sql="SELECT * FROM user
      WHERE id=? AND LOWER(UserType)='student'";

$stmt=mysqli_prepare($data,$sql);
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);

$result=mysqli_stmt_get_result($stmt);
$info=mysqli_fetch_assoc($result);

if(!$info)
{
    die("Student not found");
}

// Update student details

if(isset($_POST['update_student']))
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $new_password = $_POST['password'];

    if(!empty($new_password))
    {
        $hashed_password = password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );

        $sql = "UPDATE user SET
                Username=?,
                Email=?,
                Phone=?,
                Password=?
                WHERE id=? AND LOWER(UserType)='student'";

        $stmt = mysqli_prepare($data, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $username,
            $email,
            $phone,
            $hashed_password,
            $id
        );
    }
    else
    {
        $sql = "UPDATE user SET
                Username=?,
                Email=?,
                Phone=?
                WHERE id=? AND LOWER(UserType)='student'";

        $stmt = mysqli_prepare($data, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $username,
            $email,
            $phone,
            $id
        );
    }

    if(mysqli_stmt_execute($stmt))
    {
        header("location:view_student.php");
        exit();
    }
    else
    {
        echo "Update Failed";
    }
}


?>

<!DOCTYPE html>
<html>
<head>

    <title>Update Student</title>

    <?php include 'admin_css.php'; ?>

    <style>

   
.div_deg {
    background-color: skyblue;
    width: 400px;
    padding: 50px 30px;
    margin: 30px auto;
}

label {
    display: inline-block;
    width: 100px;
    padding: 10px;
    text-align: right;
}

input {
    margin-bottom: 10px;
}


    </style>

</head>

<body>

<?php include 'student_sidebar.php'; ?>

<div class="content">

    <center>

        <h1>Update Student</h1>

        
<div class="div_deg">

    <form method="POST">

        <div>
            <label>Username</label>
            <input type="text" name="username"
            value="<?php echo htmlspecialchars($info['Username']); ?>" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email"
            value="<?php echo htmlspecialchars($info['Email']); ?>" required>
        </div>

        <div>
            <label>Phone</label>
            <input type="text" name="phone"
            value="<?php echo htmlspecialchars($info['Phone']); ?>" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password"
            placeholder="New password (optional)">
        </div>

        <div>
            <input type="submit"
            name="update_student"
            value="Update"
            class="btn btn-success">
        </div>

    </form>

</div>
</center>
</div>

</body>
</html>
