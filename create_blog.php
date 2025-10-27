<?php
include('db.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    // Validate input
    if (empty($title) || empty($content)) {
        $message = "Please fill in all fields.";
        $message_type = "error";
    } else {
        // Insert blog post using user_id from session
        $sql = "INSERT INTO blogs (title, content, author_id) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $title, $content, $user_id);

        if ($stmt->execute()) {
            $message = "Blog post created successfully!";
            $message_type = "success";
            // Clear form
            $title = '';
            $content = '';
            // Redirect to home after 2 seconds
            header("refresh:2;url=home.php");
        } else {
            $message = "Error creating blog post.";
            $message_type = "error";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Blog</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="blog.css">
    <!-- EasyMDE Markdown Editor -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.css">
    <script src="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="home.php" class="logo">Blog App</a>
            <div class="nav-links">
                <a href="home.php">Home</a>
                <a href="create_blog.php">New Post</a>
                <span style="color: white;">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Create New Blog Post</h1>
            <a href="home.php" class="btn">Back to Home</a>
        </div>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
                <?php if ($message_type == "success"): ?>
                    <br><small>Redirecting to home page...</small>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Blog Editor -->
        <div class="editor-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">Blog Title</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" 
                           required 
                           placeholder="Enter your blog title...">
                </div>

                <div class="form-group">
                    <label for="content">Blog Content (Markdown)</label>
                    <textarea id="content"
                              name="content"><?php echo isset($content) ? htmlspecialchars($content) : ''; ?></textarea>
                </div>

                <div class="editor-actions">
                    <a href="home.php" class="btn" style="background-color: #6c757d;">Cancel</a>
                    <button type="submit" class="btn btn-success">Publish Blog</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Initialize EasyMDE Markdown Editor
        const easyMDE = new EasyMDE({
            element: document.getElementById('content'),
            spellChecker: false,
            placeholder: '',
            toolbar: ["bold", "italic", "heading", "|", "quote", "unordered-list", "ordered-list", "|", "link", "image", "|", "preview", "side-by-side", "fullscreen", "|", "guide"],
            status: ["lines", "words"],
            autosave: {
                enabled: true,
                uniqueId: "create_blog_content",
                delay: 1000,
            }
        });
    </script>
</body>
</html>


