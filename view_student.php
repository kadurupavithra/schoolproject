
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

// CSRF protection
if(empty($_SESSION['csrf_token']))
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Delete student
if(isset($_POST['delete_student']))
{
    if(!isset($_POST['csrf_token']) ||
       !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']))
    {
        die("Invalid request");
    }

    $id = (int)$_POST['id'];

    $sql = "DELETE FROM user
            WHERE id = ? AND LOWER(UserType) = 'student'";

    $stmt = mysqli_prepare($data, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    header("Location: view_student.php");
    exit();
}

// Fetch students
$sql = "SELECT id, Username, Phone, Email
        FROM user
        WHERE LOWER(UserType) = 'student'";

$result = mysqli_query($data, $sql);

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <title>View Students</title>

    <?php include 'admin_css.php'; ?>

    <style>

    
.content {
    margin-left: 220px;
    width: calc(100% - 220px);
    padding: 30px;
    box-sizing: border-box;
    overflow-x: auto;
}

.content h1 {
    text-align: center;
    margin: 20px 0 30px;
}

table {
    width: 90%;
    max-width: 1000px;
    margin: 0 auto;
    border-collapse: collapse;
    table-layout: fixed;
}

th, td {
    border: 1px solid #aaa;
    padding: 12px 8px;
    text-align: center;
    width: 20%;
    overflow-wrap: break-word;
}

th {
    background-color: skyblue;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

.btn-delete {
    background-color: red;
    color: white;
    border: none;
    padding: 7px 15px;
    border-radius: 4px;
    cursor: pointer;
}

    </style>

</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">

    <h1>View Students</h1>

    <table>

        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>

        <?php

        if(mysqli_num_rows($result) > 0)
        {
            while($row = mysqli_fetch_assoc($result))
            {
        ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td>
                <?php echo htmlspecialchars($row['Username']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['Phone']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['Email']); ?>
            </td>

            

            <td>
    <a href="update_student.php?id=<?php echo $row['id']; ?>"
       class="btn btn-primary">
        Update
    </a>
      </td>

            <td>

                <form method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this student?');">

                    <input type="hidden" name="id"
                           value="<?php echo $row['id']; ?>">

                    <input type="hidden" name="csrf_token"
                           value="<?php echo $_SESSION['csrf_token']; ?>">

                    <button type="submit"
                            name="delete_student"
                            class="btn-delete">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        <?php
            }
        }
        else
        {
            echo "<tr><td colspan='5'>No Students Found</td></tr>";
        }
        ?>

    </table>

</div>

</body>
</html>
