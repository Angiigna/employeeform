<?php

require_once "connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$employee_id = trim($_POST["employee_id"] ?? "");
$designation = trim($_POST["designation"] ?? "");
$email = trim($_POST["email"] ?? "");
$contact_number = trim($_POST["contact_number"] ?? "");

if (
    empty($first_name) ||
    empty($last_name) ||
    empty($employee_id) ||
    empty($designation) ||
    empty($email) ||
    empty($contact_number)
) {
    die("Please fill in all fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (!preg_match("/^[0-9]{10}$/", $contact_number)) {
    die("Contact number must contain exactly 10 digits.");
}

$sql = "INSERT INTO employees
        (first_name, last_name, employee_id, designation, email, contact_number)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param(
    "ssssss",
    $first_name,
    $last_name,
    $employee_id,
    $designation,
    $email,
    $contact_number
);

if ($stmt->execute()) {

    $id = $stmt->insert_id;

    $stmt->close();
    $conn->close();

    header("Location: success.php?id=" . $id);
    exit;

} else {

    die("Error saving employee: " . $stmt->error);

}
?>