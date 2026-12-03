
<?php

session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

// Connect to MySQL
$data = mysqli_connect($host, $user, $password, $db, 3307);

if (!$data) {
    die("Connection error: " . mysqli_connect_error());
}

// Check form submission
if (isset($_POST['apply'])) {

    $data_name = $_POST['name'];
    $data_email = $_POST['email'];
    $data_phone = $_POST['phone'];
    $data_message = $_POST['message'];

    // Insert data using prepared statement
    $sql = "INSERT INTO admission (name, email, phone, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($data, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $data_name,
        $data_email,
        $data_phone,
        $data_message
    );

    $result = mysqli_stmt_execute($stmt);

    if ($result) {

        $_SESSION['message'] = "Your application sent successfully";

        header("Location: index.php");
        exit();

    } else {

        echo "Apply Failed: " . mysqli_error($data);
    }
}

?>
