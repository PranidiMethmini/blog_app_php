<?php
include('db.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle blog deletion
// Handle deletion success message from view_blog.php
if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
    $message = "Blog deleted successfully!";
    $message_type = "success";
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $blog_id = intval($_GET['delete']);
    $user_id = $_SESSION['user_id'];
    
    // Delete only if user owns the blog
    $delete_sql = "DELETE FROM blogs WHERE id = ? AND author_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("ii", $blog_id, $user_id);
    
    if ($stmt->execute()) {
        $message = "Blog deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting blog.";
        $message_type = "error";
    }
    $stmt->close();
}

// Fetch all blogs with author information
$sql = "SELECT blogs.*, users.username as author_name 
        FROM blogs 
        JOIN users ON blogs.author_id = users.id 
        ORDER BY blogs.created_at DESC";

$result = $conn->query($sql);
$blogs = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $blogs[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="blog.css">
    <!-- Marked.js for Markdown rendering -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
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
        <!-- Page Header -->
        <div class="page-header">
            <h1>Latest Blog Posts</h1>
            <a href="create_blog.php" class="btn btn-success">Create New Post</a>
        </div>

        <!-- Messages -->
        <?php if (isset($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Blogs Grid -->
        <?php if (empty($blogs)): ?>
            <div class="empty-state">
                <h3>No blog posts yet!</h3>
                <p>Be the first to create a blog post.</p>
                <a href="create_blog.php" class="btn btn-success" style="margin-top: 20px;">Start Writing</a>
            </div>
        <?php else: ?>
            <div class="blog-grid">
                <?php foreach ($blogs as $blog): ?>
                    <div class="blog-card">
                        <h2>
                            <a href="view_blog.php?id=<?php echo $blog['id']; ?>" style="text-decoration: none; color: inherit;">
                                <?php echo htmlspecialchars($blog['title']); ?>
                            </a>
                        </h2>
                        <div class="blog-meta">
                            By <?php echo htmlspecialchars($blog['author_name']); ?> • 
                            <?php echo date('M j, Y', strtotime($blog['created_at'])); ?>
                        </div>
                        <div class="blog-excerpt" data-markdown="<?php echo htmlspecialchars(substr($blog['content'], 0, 200)); ?>">
                            <!-- Excerpt will be rendered here -->
                        </div>
                        
                        <!-- Actions for blog owner -->
                        <?php if ($blog['author_id'] == $_SESSION['user_id']): ?>
                            <div class="blog-actions">
                                <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="btn">Read</a>
                                <a href="edit_blog.php?id=<?php echo $blog['id']; ?>" class="btn">Edit</a>
                                <a href="?delete=<?php echo $blog['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this blog post?');">Delete</a>
                            </div>
                        <?php else: ?>
                            <div class="blog-actions">
                                <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="btn">Read More</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Configure marked.js
        marked.setOptions({
            breaks: true,
            gfm: true
        });

        // Render all blog excerpts
        document.querySelectorAll('.blog-excerpt').forEach(function(excerpt) {
            const markdown = excerpt.getAttribute('data-markdown');
            if (markdown) {
                // Parse markdown
                const html = marked.parse(markdown);
                // Strip HTML tags and truncate
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                let text = tempDiv.textContent || tempDiv.innerText || '';
                // Truncate to 150 characters
                if (text.length > 150) {
                    text = text.substr(0, 150) + '...';
                }
                excerpt.textContent = text;
            }
        });
    </script>
</body>
</html>
