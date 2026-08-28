<?php

session_start();

require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query(
    "SELECT * FROM posts ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar">

    <h2>My Blog</h2>

    <div>

        <span style="color:white;">
            Welcome,
            <?php echo htmlspecialchars($_SESSION["username"]); ?>
        </span>

        <a href="create.php">Create Post</a>

        <a href="logout.php">Logout</a>

    </div>

</nav>

<div class="container">

    <h1>Blog Posts</h1>

    <br>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($post = $result->fetch_assoc()): ?>

            <div class="card post">

                <h2>
                    <?php echo htmlspecialchars($post["title"]); ?>
                </h2>

                <small>
                    <?php echo $post["created_at"]; ?>
                </small>

                <p>
                    <?php
                    echo nl2br(
                        htmlspecialchars($post["content"])
                    );
                    ?>
                </p>

                <br>

                <a
                    class="btn"
                    href="view.php?id=<?php echo $post["id"]; ?>"
                >
                    View
                </a>

                <a
                    class="btn"
                    href="edit.php?id=<?php echo $post["id"]; ?>"
                >
                    Edit
                </a>

                <a
                    class="btn danger"
                    href="delete.php?id=<?php echo $post["id"]; ?>"
                    onclick="return confirm('Delete this post?');"
                >
                    Delete
                </a>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="card">
            <p>No posts available.</p>
        </div>

    <?php endif; ?>

</div>

</body>

</html>