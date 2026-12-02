
<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <link rel="stylesheet" href="3style.css">
</head>

<body>

<div class="container">

    <h1>Registration Successful!</h1>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $phone = htmlspecialchars($_POST['phone']);
        $gender = htmlspecialchars($_POST['gender']);
        $course = htmlspecialchars($_POST['course']);
        $address = htmlspecialchars($_POST['address']);

        echo "<h3>Student Details</h3>";

        echo "Name: " . $name . "<br><br>";

        echo "Email: " . $email . "<br><br>";

        echo "Phone: " . $phone . "<br><br>";

        echo "Gender: " . $gender . "<br><br>";

        echo "Course: " . $course . "<br><br>";

        echo "Address: " . $address . "<br><br>";

    } else {

        echo "Please submit the registration form.";

    }

    ?>

</div>

</body>
</html>
