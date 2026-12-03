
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

$sql = "SELECT * FROM courses ORDER BY id DESC";
$result = mysqli_query($data, $sql);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<title>View Courses</title>

<?php include 'admin_css.php'; ?>

<style>

.table_deg
{
    width:90%;
    margin:auto;
    margin-top:30px;
    border-collapse:collapse;
    text-align:center;
}

.th_deg
{
    background-color:skyblue;
    padding:15px;
    border:1px solid black;
}

.td_deg
{
    padding:15px;
    border:1px solid black;
}

tr:nth-child(even)
{
    background-color:#d9f0fa;
}

tr:nth-child(odd)
{
    background-color:skyblue;
}

</style>

</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">

<center>

<h1>View All Course Data</h1>

<table class="table_deg">

<tr>
    <th class="th_deg">Course ID</th>
    <th class="th_deg">Course Name</th>
    <th class="th_deg">Description</th>
    <th class="th_deg">Fees</th>
    <th class="th_deg">Duration</th>
    <th class="th_deg">Image</th>
</tr>

<?php

while($info = mysqli_fetch_assoc($result))
{

?>

<tr>

<td class="td_deg">
<?php echo $info['id']; ?>
</td>

<td class="td_deg">
<?php echo $info['course_name']; ?>
</td>

<td class="td_deg">
<?php echo $info['description']; ?>
</td>

<td class="td_deg">
<?php echo $info['fees']; ?>
</td>

<td class="td_deg">
<?php echo $info['duration']; ?>
</td>

<td class="td_deg">
<img src="<?php echo htmlspecialchars(ltrim($info['image'], '/')); ?>"
width="100px" height="100px">
</td>

</tr>

<?php
}
?>

</table>

</center>

</div>

</body>
</html>
