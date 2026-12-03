

<?php

error_reporting(0);
session_start();

if (isset($_SESSION['message'])) {

    $message = $_SESSION['message'];

    unset($_SESSION['message']);

    echo "<script>
        alert(" . json_encode($message) . ");
    </script>";
}

$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db,3307);

$sql="SELECT*FROM teacher";

$result=mysqli_query($data,$sql);

$sql="SELECT * FROM teacher";
$result=mysqli_query($data,$sql);

$sql1="SELECT * FROM courses";
$result1=mysqli_query($data,$sql1);



?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
    href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>

<body>

    <!-- Navigation Bar -->
    <nav>
        <label class="logo">W-School</label>

        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="#admission">Admission</a></li>
            <li><a href="login.php" class="btn btn-success">Login</a></li>
        </ul>
    </nav>

    <!-- Main Image Section -->
    <div class="section1">
        <label class="img_text">
            We Teach Students With Care
        </label>

        <img class="main_img" src="school.png"
        alt="School">
    </div>

    <!-- Welcome Section -->
    <div class="container welcome">
        <div class="row">


            <div class="col-md-4">
                <img class="welcome_img"
                src="playground.jpg" alt="School building">
            </div>

            <div class="col-md-8">
                <h1>Welcome to W-School</h1>

                <p>
                    W-School is committed to providing quality education
                    and creating a positive learning environment.
                    We encourage students to develop their knowledge,
                    skills, creativity and confidence.
                    Our experienced teachers support students
                    throughout their educational journey.
                </p>
            </div>

        </div>
    </div>

    <!-- Teachers Section -->
    <center>
        <h1>Our Teachers</h1>
    </center>

    <div class="container">
        <div class="row">

        <?php

         while($info=$result->fetch_assoc())
            {
                
            
            ?>

            <div class="col-md-4">
                <img class="teacher"
                src="<?php echo "{$info['image']}" ?>">

                <h3><?php echo "{$info['name']}" ?> </h3>
     
                <h5><?php echo "{$info['description']}" ?> </h5>



                </div>
            <?php
            }

            ?>
     
    </div>

    <!-- Courses Section -->
    <center>
        <h1>Our Courses</h1>
    </center>

    <div class="container">
        <div class="row">


<!-- Courses Section -->


<!-- Courses Section -->

<div class="container">
    <div class="row">

        <?php

        while($info1=mysqli_fetch_assoc($result1))
        {

        ?>

        <div class="col-md-4">

            <img class="teacher"
            src="<?php echo htmlspecialchars($info1['image']); ?>"
            alt="Course Image">

            <h3>
                <?php echo htmlspecialchars($info1['course_name']); ?>
            </h3>

            <h5>
                <?php echo htmlspecialchars($info1['description']); ?>
            </h5>

            <h5>
                Fees: ₹<?php echo htmlspecialchars($info1['fees']); ?>
            </h5>

            <h5>
                Duration: <?php echo htmlspecialchars($info1['duration']); ?>
            </h5>

        </div>

        <?php
        }

        ?>

    </div>
</div>


    <!-- Admission Form -->
    <center>
        <h1 class="adm" id="admission">Admission Form</h1>
    </center>

    <div class="admission_form">

        <form action="data_check.php" method="POST">

            <div class="adm_int">
                <label class="label_text">Name</label>

                <input class="input_deg"
                type="text" name="name"
                placeholder="Enter your name" required>
            </div>

            <div class="adm_int">
                <label class="label_text">Email</label>

                <input class="input_deg"
                type="email" name="email"
                placeholder="Enter your email" required>
            </div>

            <div class="adm_int">
                <label class="label_text">Phone</label>

                <input class="input_deg"
                type="tel" name="phone"
                placeholder="Enter your phone number" required>
            </div>

            <div class="adm_int">
                <label class="label_text">Message</label>

                <textarea class="input_txt"
                name="message"
                placeholder="Enter your message"></textarea>
            </div>

            <div class="adm_int">
                <input class="btn btn-primary"
                id="submit" type="submit" value="Apply" name="apply">
            </div>

        </form>

    </div>

    <!-- Footer -->
    <footer id="contact">
        <h3 class="footer_text">
            All Copyright Reserved by W-School
        </h3>
    </footer>

</body>
</html>
