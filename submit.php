<?php

// Check whether the form is submitted using POST

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: apply.html");
    exit();
}

// Function to safely display data

function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Retrieve form data

$name = clean($_POST['fullname'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$dob = clean($_POST['dob'] ?? '');
$gender = clean($_POST['gender'] ?? '');
$course = clean($_POST['course'] ?? '');
$address = clean($_POST['address'] ?? '');

// Validate required fields

$errors = [];

if (strlen($name) < 3) {
    $errors[] = "Invalid full name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors[] = "Invalid mobile number.";
}

if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = "Invalid gender.";
}

if (!in_array($course, ['BCA', 'BBA', 'BSc', 'BCom', 'BA', 'MCA'], true)) {
    $errors[] = "Invalid course.";
}

if (strlen($address) < 5) {
    $errors[] = "Invalid address.";
}

if (empty($_POST['terms'])) {
    $errors[] = "Please accept the terms and conditions.";
}

// Display errors if validation fails

if (!empty($errors)) {
    echo "<h2>Form Submission Failed</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</p>";
    }

    echo '<a href="apply.html">Go Back</a>';
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #74ebd5, #9face6);
            padding: 30px 15px;
        }

        .result-container {
            max-width: 600px;
            background: white;
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: green;
            margin-bottom: 20px;
        }

        .success {
            text-align: center;
            color: #555;
            margin-bottom: 25px;
        }

        .details {
            background: #f5f6fa;
            padding: 20px;
            border-radius: 8px;
        }

        .details p {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            color: #333;
        }

        .details strong {
            display: inline-block;
            width: 130px;
        }

        .back-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #667eea;
            color: white;
            padding: 12px;
            margin-top: 20px;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #4c5fd5;
        }

    </style>

</head>

<body>

    <div class="result-container">

        <h1>Registration Successful!</h1>

        <p class="success">
            Your application has been submitted successfully.
        </p>

        <div class="details">

            <p>
                <strong>Full Name:</strong>
                <?php echo $name; ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo $email; ?>
            </p>

            <p>
                <strong>Mobile:</strong>
                <?php echo $phone; ?>
            </p>

            <p>
                <strong>Date of Birth:</strong>
                <?php echo $dob; ?>
            </p>

            <p>
                <strong>Gender:</strong>
                <?php echo $gender; ?>
            </p>

            <p>
                <strong>Course:</strong>
                <?php echo $course; ?>
            </p>

            <p>
                <strong>Address:</strong>
                <?php echo nl2br($address); ?>
            </p>

        </div>

        <a href="apply.html" class="back-btn">
            Back to Registration
        </a>

    </div>

</body>

</html>