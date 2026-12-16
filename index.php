<?php
$pageTitle = "Student Registration System";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="main-container">

    <!-- LEFT WELCOME SECTION -->
    <section class="welcome-section">

        <div class="brand">
            <div class="brand-icon">S</div>
            <span>Student<span class="brand-light">Portal</span></span>
        </div>

        <div class="welcome-content">

            <span class="welcome-tag">WELCOME TO YOUR FUTURE</span>

            <h1>Start Your<br>
                Journey <span>With Us.</span>
            </h1>

            <p>
                Take the first step towards your academic success.
                Register today and become part of our growing
                student community.
            </p>

            <div class="features">

                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Simple & Easy Registration</span>
                </div>

                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Multiple Academic Departments</span>
                </div>

                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Quick Registration Process</span>
                </div>

            </div>

        </div>

        <div class="welcome-footer">
            <span>© 2026 Student Portal</span>
            <span>Learn. Grow. Succeed.</span>
        </div>

    </section>


    <!-- RIGHT REGISTRATION SECTION -->
    <section class="form-section">

        <div class="form-wrapper">

            <div class="form-heading">
                <span class="form-label">STUDENT ENROLLMENT</span>

                <h2>Create Your Account</h2>

                <p>
                    Please enter your details below to complete
                    your student registration.
                </p>
            </div>


            <form action="process.php" method="POST" novalidate>

                <!-- STUDENT NAME -->
                <div class="input-group">

                    <label for="student_name">Full Name</label>

                    <div class="input-wrapper">
                        <span class="input-icon">♙</span>

                        <input
                            type="text"
                            id="student_name"
                            name="student_name"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                </div>


                <!-- EMAIL -->
                <div class="input-group">

                    <label for="email">Email Address</label>

                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="example@email.com"
                            required
                        >
                    </div>

                </div>


                <!-- PHONE -->
                <div class="input-group">

                    <label for="phone">Phone Number</label>

                    <div class="input-wrapper">
                        <span class="input-icon">☎</span>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="Enter your phone number"
                            required
                        >
                    </div>

                </div>


                <!-- DEPARTMENT -->
                <div class="input-group">

                    <label for="department">Choose Department</label>

                    <div class="input-wrapper">
                        <span class="input-icon">▤</span>

                        <select
                            id="department"
                            name="department"
                            required
                        >

                            <option value="" disabled selected>
                                Select your department
                            </option>

                            <option value="Computer Science">
                                Computer Science
                            </option>

                            <option value="Software Engineering">
                                Software Engineering
                            </option>

                            <option value="Information Technology">
                                Information Technology
                            </option>

                            <option value="Business Administration">
                                Business Administration
                            </option>

                            <option value="Mathematics">
                                Mathematics
                            </option>

                            <option value="Electrical Engineering">
                                Electrical Engineering
                            </option>

                        </select>
                    </div>

                </div>


                <!-- SUBMIT BUTTON -->
                <button type="submit" name="register" class="submit-btn">

                    Register Now

                    <span>→</span>

                </button>

                <p class="form-note">
                    By registering, you confirm that the
                    information provided is correct.
                </p>

            </form>

        </div>

    </section>

</div>

</body>
</html>
