<?php

session_start();

require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit;
}

$id = intval($_GET["id"]);

$stmt = $conn->prepare(
    "SELECT * FROM posts WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Post not found.");
}

$post = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

    <title>
        <?php echo htmlspecialchars($post["title"]); ?>
    </title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>
            <?php echo htmlspecialchars($post["title"]); ?>
        </h1>

        <small>
            Published:
            <?php echo $post["created_at"]; ?>
        </small>

        <br><br>

        <p>
            <?php
            echo nl2br(
                htmlspecialchars($post["content"])
            );
            ?>
        </p>

        <br>

        <a
            href="dashboard.php"
            class="btn"
        >
            Back
        </a>

    </div>

</div>

</body>

</html>