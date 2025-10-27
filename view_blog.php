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

// Fetch blog with author information
$sql = "SELECT blogs.*, users.username as author_name 
        FROM blogs 
        JOIN users ON blogs.author_id = users.id 
        WHERE blogs.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $blog_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: home.php");
    exit();
}

$blog = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="blog.css">
    <!-- Marked.js for Markdown rendering -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <!-- Highlight.js for syntax highlighting -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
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
        <!-- Back Button -->
        <div style="margin-top: 20px;">
            <a href="home.php" class="btn" style="background-color: #6c757d;">← Back to Home</a>
        </div>

        <!-- Blog Content -->
        <div class="blog-content">
            <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
            
            <div class="blog-meta">
                By <?php echo htmlspecialchars($blog['author_name']); ?> • 
                <?php echo date('F j, Y \a\t g:i A', strtotime($blog['created_at'])); ?>
                <?php if ($blog['updated_at'] != $blog['created_at']): ?>
                    <br><small>Last updated: <?php echo date('F j, Y \a\t g:i A', strtotime($blog['updated_at'])); ?></small>
                <?php endif; ?>
            </div>

            <div class="content" id="markdown-content">
                <!-- Markdown content will be rendered here -->
            </div>

            <!-- Hidden element to store markdown content -->
            <div style="display:none;" id="raw-markdown"><?php echo htmlspecialchars($blog['content']); ?></div>

            <!-- Actions for blog owner -->
            <?php if ($blog['author_id'] == $_SESSION['user_id']): ?>
                <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #dee2e6;">
                    <h3>Manage This Post</h3>
                    <div class="blog-actions" style="margin-top: 15px;">
                        <a href="edit_blog.php?id=<?php echo $blog['id']; ?>" class="btn">Edit Post</a>
                        <!-- <a href="?delete=<?php echo $blog['id']; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this blog post?');">Delete Post</a> -->
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Configure marked.js
        marked.setOptions({
            highlight: function(code, lang) {
                if (lang && hljs.getLanguage(lang)) {
                    return hljs.highlight(code, { language: lang }).value;
                }
                return hljs.highlightAuto(code).value;
            },
            breaks: true,
            gfm: true
        });

        // Render markdown content
        const rawMarkdown = document.getElementById('raw-markdown').textContent;
        const renderedHTML = marked.parse(rawMarkdown);
        document.getElementById('markdown-content').innerHTML = renderedHTML;

        // Apply syntax highlighting
        document.querySelectorAll('pre code').forEach((block) => {
            hljs.highlightBlock(block);
        });
    </script>
</body>
</html>

<?php
// Handle blog deletion from view page
if (isset($_GET['delete']) && $_GET['delete'] == $blog_id) {
    if ($blog['author_id'] == $_SESSION['user_id']) {
        $delete_sql = "DELETE FROM blogs WHERE id = ? AND author_id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("ii", $blog_id, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            header("Location: home.php?deleted=1");
            exit();
        }
        $stmt->close();
    }
    header("Location: home.php");
    exit();
}
?>


