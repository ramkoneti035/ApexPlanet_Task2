<?php

session_start();

require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    if (empty($title) || empty($content)) {

        $message = "Please fill all fields.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO posts (title, content) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $title, $content);

        if ($stmt->execute()) {

            header("Location: dashboard.php");
            exit;

        } else {

            $message = "Failed to create post.";

        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Create Post</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Create New Post</h1>

        <?php if ($message): ?>

            <p class="error">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>

        <form method="POST">

            <label>Title</label>

            <input
                type="text"
                name="title"
                required
            >

            <label>Content</label>

            <textarea
                name="content"
                required
            ></textarea>

            <button type="submit">
                Publish Post
            </button>

            <a
                href="dashboard.php"
                class="btn"
            >
                Cancel
            </a>

        </form>

    </div>

</div>

</body>

</html>