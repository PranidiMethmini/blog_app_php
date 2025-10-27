<?php
include('db.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get blog ID from URL
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($blog_id <= 0) {
    header("Location: home.php");
    exit();
}

// Fetch blog to check ownership and get current data
$sql = "SELECT * FROM blogs WHERE id = ? AND author_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $blog_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: home.php");
    exit();
}

$blog = $result->fetch_assoc();
$stmt->close();

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    // Validate input
    if (empty($title) || empty($content)) {
        $message = "Please fill in all fields.";
        $message_type = "error";
    } else {
        // Update blog post
        $update_sql = "UPDATE blogs SET title = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND author_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ssii", $title, $content, $blog_id, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $message = "Blog post updated successfully!";
            $message_type = "success";
            // Update local blog data
            $blog['title'] = $title;
            $blog['content'] = $content;
            // Redirect to view page after 2 seconds
            header("refresh:2;url=view_blog.php?id=" . $blog_id);
        } else {
            $message = "Error updating blog post.";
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
    <title>Edit Blog Post</title>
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
            <h1>Edit Blog Post</h1>
            <div>
                <a href="view_blog.php?id=<?php echo $blog_id; ?>" class="btn" style="background-color: #6c757d;">View Post</a>
                <a href="home.php" class="btn" style="background-color: #6c757d;">Back to Home</a>
            </div>
        </div>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
                <?php if ($message_type == "success"): ?>
                    <br><small>Redirecting to blog view...</small>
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
                           value="<?php echo htmlspecialchars($blog['title']); ?>" 
                           required 
                           placeholder="Enter your blog title...">
                </div>

                <div class="form-group">
                    <label for="content">Blog Content (Markdown)</label>
                    <textarea id="content"
                              name="content"><?php echo htmlspecialchars($blog['content']); ?></textarea>
                </div>

                <div class="editor-actions">
                    <a href="view_blog.php?id=<?php echo $blog_id; ?>" class="btn" style="background-color: #6c757d;">Cancel</a>
                    <button type="submit" class="btn btn-success">Update Blog</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Initialize EasyMDE Markdown Editor
        const easyMDE = new EasyMDE({
            element: document.getElementById('content'),
            spellChecker: false,
            placeholder: 'Write your blog content in Markdown...',
            toolbar: ["bold", "italic", "heading", "|", "quote", "unordered-list", "ordered-list", "|", "link", "image", "|", "preview", "side-by-side", "fullscreen", "|", "guide"],
            status: ["lines", "words"],
            autosave: {
                enabled: true,
                uniqueId: "edit_blog_content_<?php echo $blog_id; ?>",
                delay: 1000,
            }
        });

        // Form validation before submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const content = easyMDE.value().trim();
            if (content === '') {
                e.preventDefault();
                alert('Please write some content for your blog post.');
                return false;
            }
        });
    </script>
</body>
</html>


