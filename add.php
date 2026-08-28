<?php
include 'connection.php';

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $age = (int) $_POST['age'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || $age <= 0) {
        die("Please enter valid student details.");
    }

    // Prepared statement
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO student (name, age, email, phone)
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "siss",
        $name,
        $age,
        $email,
        $phone
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: index.php");
        exit();

    } else {

        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
</head>

<body>

<h1>Add Student</h1>

<form method="POST">

    <label>Name:</label>
    <input
        type="text"
        name="name"
        required
    >

    <br><br>

    <label>Age:</label>
    <input
        type="number"
        name="age"
        min="1"
        required
    >

    <br><br>

    <label>Email:</label>
    <input
        type="email"
        name="email"
        required
    >

    <br><br>

    <label>Phone:</label>
    <input
        type="text"
        name="phone"
        required
    >

    <br><br>

    <input
        type="submit"
        name="submit"
        value="Add Student"
    >

</form>

<br>

<a href="index.php">Back</a>

</body>

</html>