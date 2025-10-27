<?php 
include 'connection.php'; 
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: index.php");
   exit();
}

// Handle post creation
if (isset($_POST['create_post'])) {
    $content = $_POST['post_content'];
    $post_type = $_POST['post_type'];
    $scheduled_time = $_POST['scheduled_time'];
    
    // In a real implementation, this would integrate with Facebook API
    // For now, we'll just store in a local table or show success message
    $success_message = "Post created successfully! (This is a demo - no actual Facebook post was made)";
}

// Sample posts data
$posts = [
    [
        'id' => 1,
        'content' => 'Exciting news! Our new product line is now available. Check out the amazing features and benefits that will revolutionize your experience.',
        'type' => 'text',
        'status' => 'published',
        'likes' => 234,
        'comments' => 45,
        'shares' => 12,
        'created_at' => '2024-01-15 10:30:00',
        'scheduled_at' => null
    ],
    [
        'id' => 2,
        'content' => 'Behind the scenes: Our manufacturing process ensures the highest quality standards. Watch how we create products that exceed expectations.',
        'type' => 'video',
        'status' => 'published',
        'likes' => 189,
        'comments' => 23,
        'shares' => 8,
        'created_at' => '2024-01-14 14:20:00',
        'scheduled_at' => null
    ],
    [
        'id' => 3,
        'content' => 'Customer testimonial: "This product has completely changed how we work. Highly recommended!" - Sarah M.',
        'type' => 'text',
        'status' => 'scheduled',
        'likes' => 0,
        'comments' => 0,
        'shares' => 0,
        'created_at' => '2024-01-13 09:15:00',
        'scheduled_at' => '2024-01-16 15:00:00'
    ],
    [
        'id' => 4,
        'content' => 'Weekly industry insights: The latest trends in our sector and how they impact your business.',
        'type' => 'link',
        'status' => 'draft',
        'likes' => 0,
        'comments' => 0,
        'shares' => 0,
        'created_at' => '2024-01-12 16:45:00',
        'scheduled_at' => null
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <title>Facebook Posts - Product Scanner</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --facebook-blue: #1877f2;
      --facebook-dark-blue: #166fe5;
      --facebook-gray: #f0f2f5;
      --facebook-dark-gray: #65676b;
    }
    
    body {
      background-color: var(--facebook-gray);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .navbar-brand {
      color: var(--facebook-blue) !important;
      font-weight: bold;
      font-size: 1.5rem;
    }
    
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }
    
    .card:hover {
      transform: translateY(-2px);
    }
    
    .facebook-btn {
      background-color: var(--facebook-blue);
      border: none;
      color: white;
      padding: 0.5rem 1.5rem;
      border-radius: 8px;
      font-weight: 500;
      transition: background-color 0.2s ease;
    }
    
    .facebook-btn:hover {
      background-color: var(--facebook-dark-blue);
      color: white;
    }
    
    .post-card {
      border-left: 4px solid var(--facebook-blue);
      margin-bottom: 1rem;
    }
    
    .sidebar {
      background: white;
      min-height: 100vh;
      box-shadow: 2px 0 8px rgba(0,0,0,0.1);
    }
    
    .sidebar .nav-link {
      color: var(--facebook-dark-gray);
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      margin: 0.25rem 1rem;
      transition: all 0.2s ease;
    }
    
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: var(--facebook-blue);
      color: white;
    }
    
    .content-area {
      padding: 2rem;
    }
    
    .post-item {
      background: white;
      border-radius: 8px;
      padding: 1.5rem;
      margin-bottom: 1rem;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }
    
    .post-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }
    
    .post-content {
      margin-bottom: 1rem;
      line-height: 1.6;
    }
    
    .post-stats {
      display: flex;
      gap: 2rem;
      color: var(--facebook-dark-gray);
      border-top: 1px solid #eee;
      padding-top: 1rem;
    }
    
    .stat-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .status-badge {
      padding: 0.25rem 0.75rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .status-published {
      background-color: #d4edda;
      color: #155724;
    }
    
    .status-scheduled {
      background-color: #fff3cd;
      color: #856404;
    }
    
    .status-draft {
      background-color: #f8d7da;
      color: #721c24;
    }
    
    .create-post-form {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid #ddd;
      padding: 0.75rem;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--facebook-blue);
      box-shadow: 0 0 0 0.2rem rgba(24, 119, 242, 0.25);
    }
    
    .post-type-icon {
      width: 20px;
      height: 20px;
      display: inline-block;
      margin-right: 0.5rem;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3 col-lg-2 sidebar">
        <div class="p-3">
          <h4 class="text-center mb-4">
            <i class="fab fa-facebook text-primary"></i> Facebook
          </h4>
        </div>
        <nav class="nav flex-column">
          <a class="nav-link" href="facebook_dashboard.php">
            <i class="fas fa-chart-line me-2"></i> Overview
          </a>
          <a class="nav-link active" href="facebook_posts.php">
            <i class="fas fa-edit me-2"></i> Posts
          </a>
          <a class="nav-link" href="#analytics">
            <i class="fas fa-chart-bar me-2"></i> Analytics
          </a>
          <a class="nav-link" href="#audience">
            <i class="fas fa-users me-2"></i> Audience
          </a>
          <a class="nav-link" href="#settings">
            <i class="fas fa-cog me-2"></i> Settings
          </a>
          <hr>
          <a class="nav-link" href="dashboard.php">
            <i class="fas fa-arrow-left me-2"></i> Back to Main
          </a>
          <a class="nav-link" href="logout.php">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
          </a>
        </nav>
      </div>

      <!-- Main Content -->
      <div class="col-md-9 col-lg-10 content-area">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit text-primary me-2"></i>Facebook Posts
          </h1>
          <button class="btn facebook-btn" data-bs-toggle="modal" data-bs-target="#createPostModal">
            <i class="fas fa-plus me-1"></i> Create New Post
          </button>
        </div>

        <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Create Post Form -->
        <div class="create-post-form">
          <h5 class="mb-3">
            <i class="fas fa-plus-circle text-primary me-2"></i>Create New Post
          </h5>
          <form method="POST">
            <div class="row">
              <div class="col-md-8">
                <div class="mb-3">
                  <label for="post_content" class="form-label">Post Content</label>
                  <textarea class="form-control" id="post_content" name="post_content" rows="4" 
                            placeholder="What's on your mind? Share something with your audience..." required></textarea>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label for="post_type" class="form-label">Post Type</label>
                  <select class="form-select" id="post_type" name="post_type" required>
                    <option value="text">Text Post</option>
                    <option value="image">Image Post</option>
                    <option value="video">Video Post</option>
                    <option value="link">Link Post</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="scheduled_time" class="form-label">Schedule (Optional)</label>
                  <input type="datetime-local" class="form-control" id="scheduled_time" name="scheduled_time">
                </div>
                <button type="submit" name="create_post" class="btn facebook-btn w-100">
                  <i class="fas fa-paper-plane me-1"></i> Create Post
                </button>
              </div>
            </div>
          </form>
        </div>

        <!-- Posts List -->
        <div class="row">
          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5>
                <i class="fas fa-list text-primary me-2"></i>All Posts
              </h5>
              <div class="btn-group" role="group">
                <input type="radio" class="btn-check" name="filter" id="all" autocomplete="off" checked>
                <label class="btn btn-outline-primary" for="all">All</label>
                
                <input type="radio" class="btn-check" name="filter" id="published" autocomplete="off">
                <label class="btn btn-outline-primary" for="published">Published</label>
                
                <input type="radio" class="btn-check" name="filter" id="scheduled" autocomplete="off">
                <label class="btn btn-outline-primary" for="scheduled">Scheduled</label>
                
                <input type="radio" class="btn-check" name="filter" id="draft" autocomplete="off">
                <label class="btn btn-outline-primary" for="draft">Drafts</label>
              </div>
            </div>

            <?php foreach ($posts as $post): ?>
            <div class="post-item" data-status="<?php echo $post['status']; ?>">
              <div class="post-header">
                <div class="d-flex align-items-center">
                  <span class="post-type-icon">
                    <?php if ($post['type'] == 'text'): ?>
                      <i class="fas fa-font text-primary"></i>
                    <?php elseif ($post['type'] == 'image'): ?>
                      <i class="fas fa-image text-success"></i>
                    <?php elseif ($post['type'] == 'video'): ?>
                      <i class="fas fa-video text-danger"></i>
                    <?php else: ?>
                      <i class="fas fa-link text-warning"></i>
                    <?php endif; ?>
                  </span>
                  <span class="text-muted"><?php echo ucfirst($post['type']); ?> Post</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <span class="status-badge status-<?php echo $post['status']; ?>">
                    <?php echo ucfirst($post['status']); ?>
                  </span>
                  <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                      <li><a class="dropdown-item" href="#"><i class="fas fa-copy me-2"></i>Duplicate</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i>Delete</a></li>
                    </ul>
                  </div>
                </div>
              </div>
              
              <div class="post-content">
                <?php echo htmlspecialchars($post['content']); ?>
              </div>
              
              <div class="post-stats">
                <div class="stat-item">
                  <i class="fas fa-heart text-danger"></i>
                  <span><?php echo $post['likes']; ?> likes</span>
                </div>
                <div class="stat-item">
                  <i class="fas fa-comment text-primary"></i>
                  <span><?php echo $post['comments']; ?> comments</span>
                </div>
                <div class="stat-item">
                  <i class="fas fa-share text-success"></i>
                  <span><?php echo $post['shares']; ?> shares</span>
                </div>
                <div class="stat-item">
                  <i class="fas fa-clock text-muted"></i>
                  <span><?php echo date('M j, Y g:i A', strtotime($post['created_at'])); ?></span>
                </div>
                <?php if ($post['scheduled_at']): ?>
                <div class="stat-item">
                  <i class="fas fa-calendar text-warning"></i>
                  <span>Scheduled: <?php echo date('M j, Y g:i A', strtotime($post['scheduled_at'])); ?></span>
                </div>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Filter posts by status
    document.querySelectorAll('input[name="filter"]').forEach(radio => {
      radio.addEventListener('change', function() {
        const status = this.id;
        const posts = document.querySelectorAll('.post-item');
        
        posts.forEach(post => {
          if (status === 'all' || post.dataset.status === status) {
            post.style.display = 'block';
          } else {
            post.style.display = 'none';
          }
        });
      });
    });

    // Character counter for post content
    const textarea = document.getElementById('post_content');
    const maxLength = 5000;
    
    textarea.addEventListener('input', function() {
      const remaining = maxLength - this.value.length;
      let counter = document.getElementById('char-counter');
      
      if (!counter) {
        counter = document.createElement('small');
        counter.id = 'char-counter';
        counter.className = 'text-muted';
        this.parentNode.appendChild(counter);
      }
      
      counter.textContent = `${remaining} characters remaining`;
      
      if (remaining < 100) {
        counter.className = 'text-warning';
      } else {
        counter.className = 'text-muted';
      }
    });
  </script>
</body>
</html>