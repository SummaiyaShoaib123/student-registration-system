<?php

// ======================================
// FUNCTION 1: Clean User Input
// ======================================

function cleanInput($data) {

    $data = trim($data);
    $data = stripslashes($data);

    return $data;
}


// ======================================
// FUNCTION 2: Validate Required Fields
// ======================================

function validateRequiredFields($student) {

    $errors = [];

    foreach ($student as $field => $value) {

        if (empty(trim($value))) {

            $fieldName = ucfirst(str_replace("_", " ", $field));

            $errors[] = $fieldName . " is required.";

        }

    }

    return $errors;
}


// ======================================
// FUNCTION 3: Validate Email
// ======================================

function validateEmail($email) {

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        return false;

    }

    return true;
}


// ======================================
// FUNCTION 4: Validate Phone Number
// ======================================

function validatePhone($phone) {

    return preg_match('/^[0-9+\-\s()]{7,20}$/', $phone);
}


// ======================================
// FUNCTION 5: Secure HTML Output
// ======================================

function escapeOutput($data) {

    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

}

?>
