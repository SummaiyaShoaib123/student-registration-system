<?php

// Include reusable functions
require_once "functions.php";


// ======================================
// STEP 1: Check POST Method
// ======================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit();

}


// ======================================
// STEP 2: Collect Form Data
// ======================================

$student = [

    "student_name" => cleanInput($_POST["student_name"] ?? ""),

    "email" => cleanInput($_POST["email"] ?? ""),

    "phone" => cleanInput($_POST["phone"] ?? ""),

    "department" => cleanInput($_POST["department"] ?? "")

];


// ======================================
// STEP 3: Define Departments
// ======================================

$allowedDepartments = [

    "Computer Science",
    "Software Engineering",
    "Information Technology",
    "Business Administration",
    "Mathematics",
    "Electrical Engineering"

];


// ======================================
// STEP 4: Validate Form Data
// ======================================

$errors = validateRequiredFields($student);


// Email validation
if (!empty($student["email"]) &&
    !validateEmail($student["email"])) {

    $errors[] = "Please enter a valid email address.";

}


// Phone validation
if (!empty($student["phone"]) &&
    !validatePhone($student["phone"])) {

    $errors[] = "Please enter a valid phone number.";

}


// Department validation
if (!empty($student["department"]) &&
    !in_array($student["department"], $allowedDepartments, true)) {

    $errors[] = "Please select a valid department.";

}


// ======================================
// STEP 5: Check Registration Status
// ======================================

$registrationSuccessful = empty($errors);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Result | Student Portal</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="result-container">

    <?php if ($registrationSuccessful): ?>

        <!-- SUCCESS MESSAGE -->

        <div class="result-icon success-icon">✓</div>

        <span class="result-label">REGISTRATION COMPLETED</span>

        <h1>Congratulations!</h1>

        <p class="result-description">
            Your student registration has been successfully
            submitted. Here are your registration details.
        </p>


        <!-- STUDENT INFORMATION -->

        <div class="student-card">

            <div class="student-card-heading">

                <div>
                    <span class="small-heading">STUDENT PROFILE</span>

                    <h2>Registration Details</h2>
                </div>

                <span class="verified-badge">✓ Verified</span>

            </div>


            <div class="student-details">

                <?php

                // Display student information using a foreach loop

                foreach ($student as $field => $value):

                    $fieldName = ucfirst(
                        str_replace("_", " ", $field)
                    );

                ?>

                    <div class="detail-row">

                        <span class="detail-label">
                            <?php echo escapeOutput($fieldName); ?>
                        </span>

                        <strong>
                            <?php echo escapeOutput($value); ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>


        <div class="result-actions">

            <a href="index.php" class="back-btn">
                Register Another Student
                <span>→</span>
            </a>

        </div>


    <?php else: ?>

        <!-- ERROR MESSAGE -->

        <div class="result-icon error-icon">!</div>

        <span class="result-label error-label">
            REGISTRATION UNSUCCESSFUL
        </span>

        <h1>Please Check Your Details</h1>

        <p class="result-description">
            We couldn't complete your registration.
            Please correct the following errors.
        </p>


        <div class="error-card">

            <h3>Validation Errors</h3>

            <ul>

                <?php foreach ($errors as $error): ?>

                    <li>
                        <?php echo escapeOutput($error); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>


        <a href="index.php" class="back-btn">
            Back to Registration Form
            <span>→</span>
        </a>


    <?php endif; ?>

</div>

</body>

</html>
