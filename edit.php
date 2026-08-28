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

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    if (empty($title) || empty($content)) {

        $message = "Please fill all fields.";

    } else {

        $update = $conn->prepare(
            "UPDATE posts SET title = ?, content = ? WHERE id = ?"
        );

        $update->bind_param(
            "ssi",
            $title,
            $content,
            $id
        );

        if ($update->execute()) {

            header("Location: dashboard.php");
            exit;

        } else {

            $message = "Update failed.";

        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Post</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Edit Post</h1>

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
                value="<?php echo htmlspecialchars($post["title"]); ?>"
                required
            >

            <label>Content</label>

            <textarea
                name="content"
                required
            ><?php echo htmlspecialchars($post["content"]); ?></textarea>

            <button type="submit">
                Update Post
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