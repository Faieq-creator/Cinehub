<?php
$error = "";
$done  = false;

function valid_email($email) {
    return strlen($email) <= 254
        && filter_var($email, FILTER_VALIDATE_EMAIL)
        && preg_match('/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9\-]+(\.[A-Za-z0-9\-]+)*\.[A-Za-z]{2,}$/', $email)
        && strpos($email, '..') === false;
}

function valid_password($password) {
    if (strlen($password) < 8 || strlen($password) > 64) return "Password must be 8 to 64 characters long.";
    if (preg_match('/\s/', $password))                   return "Password cannot contain spaces.";
    if (!preg_match('/[A-Z]/', $password))               return "Password must contain at least one uppercase letter.";
    if (!preg_match('/[a-z]/', $password))               return "Password must contain at least one lowercase letter.";

    return "";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email    = strtolower(trim($_POST["email"] ?? ""));
    $company  = trim($_POST["companyname"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm_password"] ?? "";

    if ($fullname == "" || $username == "" || $email == "" || $company == "" || $password == "" || $confirm == "") {
        $error = "Please fill in all required fields.";
    } elseif (!valid_email($email)) {
        $error = "Please enter a valid email address (example: name@gmail.com).";
    } elseif ($phone != "" && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        $error = "Please enter a valid phone number (7 to 15 digits).";
    } elseif (valid_password($password) != "") {
        $error = valid_password($password);
    } elseif ($password != $confirm) {
        $error = "Password and Confirm Password do not match.";
    } else {
        $done = true;
    }
}
