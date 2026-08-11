<?php

require_once "connect.php";

$id = $_GET["id"] ?? "";

if (!ctype_digit($id)) {
    die("Invalid employee ID.");
}

$sql = "SELECT
            first_name,
            last_name,
            employee_id,
            designation,
            email,
            contact_number,
            created_at
        FROM employees
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error.");
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Employee not found.");
}

$employee = $result->fetch_assoc();

$stmt->close();
$conn->close();

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <div class="form-container">

        <h1>Registration Successful!</h1>

        <p>
            Employee details have been successfully saved.
        </p>

        <hr>

        <p>
            <strong>First Name:</strong>
            <?= htmlspecialchars($employee["first_name"]) ?>
        </p>

        <p>
            <strong>Last Name:</strong>
            <?= htmlspecialchars($employee["last_name"]) ?>
        </p>

        <p>
            <strong>Employee ID:</strong>
            <?= htmlspecialchars($employee["employee_id"]) ?>
        </p>

        <p>
            <strong>Designation:</strong>
            <?= htmlspecialchars($employee["designation"]) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($employee["email"]) ?>
        </p>

        <p>
            <strong>Contact Number:</strong>
            <?= htmlspecialchars($employee["contact_number"]) ?>
        </p>

        <br>

        <a href="index.php">
            Register Another Employee
        </a>

    </div>

</body>

</html>