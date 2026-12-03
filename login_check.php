
<?php

session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

$data = mysqli_connect($host, $user, $password, $db, 3307);

if (!$data) {
    die("Connection error: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['username']);
    $pass = $_POST['password'];

    // Search using username
    $sql = "SELECT * FROM user WHERE Username = ?";

    $stmt = mysqli_prepare($data, $sql);

    mysqli_stmt_bind_param($stmt, "s", $name);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $validRow = null;

    // Check all matching username records
    while ($row = mysqli_fetch_assoc($result)) {

        $db_password = $row['Password'];

        if (!is_string($db_password) || $db_password === '') {
            continue;
        }

        // Check hashed or normal password
        if (
            password_verify($pass, $db_password) ||
            hash_equals($db_password, $pass)
        ) {
            $validRow = $row;
            break;
        }
    }

    if ($validRow !== null) {

        $_SESSION['Username'] = $validRow['Username'];
        $_SESSION['UserType'] = strtolower($validRow['UserType']);

        if ($_SESSION['UserType'] == "admin") {

            header("Location: adminhome.php");
            exit();

        }
        elseif ($_SESSION['UserType'] == "student") {

            header("Location: studenthome.php");
            exit();

        }

    }

    $_SESSION['loginMessage'] =
        "Username or password do not match";

    header("Location: login.php");
    exit();
}

?>
