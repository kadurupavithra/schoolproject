
<?php
session_start();

if (!isset($_SESSION['Username'])) {
    header("location:login.php");
    exit();
}
elseif (strtolower($_SESSION['UserType']) != 'student') {
    header("location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    

     <?php include 'admin_css.php'; ?>

    

<body>

    <aside>
        <ul>
            <li>
                <a href="student_profile.php">My Course</a>
            </li>

            <li>
                <a href="view_student.php">My Result</a>
            </li>
        </ul>
    </aside>

    <div class="content">
        <h1>Welcome to Student Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['Username']); ?>!</p>
    </div>

</body>
</html>
