<?php 
include '../connection.php'; 
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: index.php");
   exit();
}

// ===== FETCH FACEBOOK DASHBOARD DATA =====
$total_posts = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rpos_products"))['total'];
$scheduled_posts = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rpos_products WHERE status='Verified'"))['total'];
$draft_posts = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rpos_products WHERE status='Unverified'"))['total'];
$total_engagement = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rpos_orders"))['total'];

// ===== BUILD ENGAGEMENT CHART DATA =====
$chart_data = '';
$query = mysqli_query($conn, "SELECT DATE_FORMAT(order_date, '%M') AS time, COUNT(*) AS engagement FROM rpos_orders GROUP BY MONTH(order_date)");
while ($row = mysqli_fetch_assoc($query)) {
   $chart_data .= "{ time:'".$row['time']."', engagement:".$row['engagement']."}, ";
}
$chart_data = rtrim($chart_data, ", ");

// Sample data for demonstration
$recent_posts = [
    ['content' => 'Exciting news! Our new product launch is coming soon! 🚀', 'likes' => 245, 'comments' => 23, 'shares' => 12, 'time' => '2 hours ago'],
    ['content' => 'Behind the scenes: Our team working hard on innovation 💪', 'likes' => 189, 'comments' => 15, 'shares' => 8, 'time' => '5 hours ago'],
    ['content' => 'Customer spotlight: Amazing feedback from our community! ⭐', 'likes' => 312, 'comments' => 28, 'shares' => 19, 'time' => '1 day ago']
];

$page_insights = [
    'page_views' => 15420,
    'page_likes' => 8934,
    'post_reach' => 23456,
    'engagement_rate' => 4.2
];
?>chart_data, ", ");
?><!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="../img/logo/logo.png" rel="icon">
  <title>Facebook Dashboard - Social Media Manager</title>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="../css/ruang-admin.min.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --facebook-blue: #1877f2;
      --facebook-dark-blue: #166fe5;
      --facebook-gray: #f0f2f5;
      --facebook-dark-gray: #65676b;
      --facebook-text: #1c1e21;
      --facebook-green: #42b883;
    }
    
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-color: var(--facebook-gray);
      color: var(--facebook-text);
    }
    
    .facebook-header {
      background: white;
      border-bottom: 1px solid #dadde1;
      padding: 8px 16px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    
    .facebook-logo {
      color: var(--facebook-blue);
      font-size: 24px;
      font-weight: bold;
    }
    
    .facebook-sidebar {
      background: white;
      border-right: 1px solid #dadde1;
      min-height: calc(100vh - 60px);
      padding: 16px 0;
    }
    
    .sidebar-item {
      padding: 8px 16px;
      margin: 4px 8px;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.2s;
      display: flex;
      align-items: center;
      color: var(--facebook-text);
      text-decoration: none;
    }
    
    .sidebar-item:hover {
      background-color: var(--facebook-gray);
      text-decoration: none;
      color: var(--facebook-text);
    }
    
    .sidebar-item.active {
      background-color: var(--facebook-blue);
      color: white;
    }
    
    .sidebar-item i {
      margin-right: 12px;
      width: 20px;
    }
    
    .facebook-card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
      margin-bottom: 16px;
      overflow: hidden;
    }
    
    .card-header {
      padding: 16px;
      border-bottom: 1px solid #dadde1;
      font-weight: 600;
      font-size: 16px;
    }
    
    .card-body {
      padding: 16px;
    }
    
    .stat-card {
      background: white;
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }
    
    .stat-card:hover {
      transform: translateY(-2px);
    }
    
    .stat-number {
      font-size: 32px;
      font-weight: bold;
      color: var(--facebook-blue);
      margin-bottom: 8px;
    }
    
    .stat-label {
      color: var(--facebook-dark-gray);
      font-size: 14px;
      font-weight: 500;
    }
    
    .post-item {
      padding: 16px;
      border-bottom: 1px solid #dadde1;
    }
    
    .post-item:last-child {
      border-bottom: none;
    }
    
    .post-content {
      margin-bottom: 12px;
      line-height: 1.5;
    }
    
    .post-stats {
      display: flex;
      gap: 20px;
      color: var(--facebook-dark-gray);
      font-size: 14px;
    }
    
    .post-time {
      color: var(--facebook-dark-gray);
      font-size: 12px;
      margin-bottom: 8px;
    }
    
    .btn-facebook {
      background-color: var(--facebook-blue);
      border-color: var(--facebook-blue);
      color: white;
      border-radius: 6px;
      font-weight: 500;
      padding: 8px 16px;
    }
    
    .btn-facebook:hover {
      background-color: var(--facebook-dark-blue);
      border-color: var(--facebook-dark-blue);
      color: white;
    }
    
    .create-post {
      background: white;
      border-radius: 8px;
      padding: 16px;
      margin-bottom: 16px;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }
    
    .post-input {
      border: none;
      background: var(--facebook-gray);
      border-radius: 20px;
      padding: 12px 16px;
      width: 100%;
      resize: none;
    }
    
    .post-input:focus {
      outline: none;
      box-shadow: 0 0 0 2px var(--facebook-blue);
    }
    
    .insight-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 20px;
    }
    
    .chart-container {
      background: white;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>sheet">
</head><body>
  <!-- Facebook Header -->
  <div class="facebook-header">
    <div class="d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <div class="facebook-logo">facebook</div>
        <div class="ml-4">
          <input type="text" class="form-control" placeholder="Search Facebook" style="width: 300px; border-radius: 20px; background: var(--facebook-gray); border: none; padding: 8px 16px;">
        </div>
      </div>
      <div class="d-flex align-items-center">
        <div class="dropdown">
          <button class="btn btn-link dropdown-toggle" type="button" data-toggle="dropdown">
            <i class="fas fa-user-circle fa-2x text-primary"></i>
          </button>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="#">Profile</a>
            <a class="dropdown-item" href="#">Settings</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="logout.php">Logout</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid">
    <div class="row">
      <!-- Facebook Sidebar -->
      <div class="col-md-2 facebook-sidebar">
        <a href="#" class="sidebar-item active">
          <i class="fas fa-home"></i>
          <span>Home</span>
        </a>
        <a href="#" class="sidebar-item">
          <i class="fas fa-chart-line"></i>
          <span>Analytics</span>
        </a>
        <a href="#" class="sidebar-item">
          <i class="fas fa-pen"></i>
          <span>Create Post</span>
        </a>
        <a href="#" class="sidebar-item">
          <i class="fas fa-calendar"></i>
          <span>Scheduled</span>
        </a>
        <a href="#" class="sidebar-item">
          <i class="fas fa-users"></i>
          <span>Audience</span>
        </a>
        <a href="#" class="sidebar-item">
          <i class="fas fa-cog"></i>
          <span>Settings</span>
        </a>
      </div>

      <!-- Main Content -->
      <div class="col-md-7">
        <!-- Create Post Section -->
        <div class="create-post">
          <div class="d-flex align-items-center mb-3">
            <i class="fas fa-user-circle fa-2x text-primary mr-3"></i>
            <div>
              <div class="font-weight-bold"><?php echo $_SESSION['fullname'] ?? 'Admin User'; ?></div>
              <div class="text-muted small">What's on your mind?</div>
            </div>
          </div>
          <textarea class="post-input" rows="3" placeholder="What's on your mind?"></textarea>
          <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="d-flex">
              <button class="btn btn-link text-muted">
                <i class="fas fa-image text-success"></i> Photo/Video
              </button>
              <button class="btn btn-link text-muted">
                <i class="fas fa-smile text-warning"></i> Feeling/Activity
              </button>
            </div>
            <button class="btn btn-facebook">Post</button>
          </div>
        </div>

        <!-- Recent Posts -->
        <div class="facebook-card">
          <div class="card-header">
            <i class="fas fa-clock mr-2"></i>Recent Posts
          </div>
          <div class="card-body p-0">
            <?php foreach($recent_posts as $post): ?>
            <div class="post-item">
              <div class="post-time"><?php echo $post['time']; ?></div>
              <div class="post-content"><?php echo $post['content']; ?></div>
              <div class="post-stats">
                <span><i class="fas fa-thumbs-up text-primary"></i> <?php echo $post['likes']; ?></span>
                <span><i class="fas fa-comment"></i> <?php echo $post['comments']; ?></span>
                <span><i class="fas fa-share"></i> <?php echo $post['shares']; ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Right Sidebar - Analytics -->
      <div class="col-md-3">
        <!-- Page Insights -->
        <div class="facebook-card">
          <div class="card-header">
            <i class="fas fa-chart-bar mr-2"></i>Page Insights
          </div>
          <div class="card-body">
            <div class="insight-grid">
              <div class="stat-card">
                <div class="stat-number"><?php echo number_format($page_insights['page_views']); ?></div>
                <div class="stat-label">Page Views</div>
              </div>
              <div class="stat-card">
                <div class="stat-number"><?php echo number_format($page_insights['page_likes']); ?></div>
                <div class="stat-label">Page Likes</div>
              </div>
              <div class="stat-card">
                <div class="stat-number"><?php echo number_format($page_insights['post_reach']); ?></div>
                <div class="stat-label">Post Reach</div>
              </div>
              <div class="stat-card">
                <div class="stat-number"><?php echo $page_insights['engagement_rate']; ?>%</div>
                <div class="stat-label">Engagement Rate</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Stats -->
        <div class="facebook-card">
          <div class="card-header">
            <i class="fas fa-tachometer-alt mr-2"></i>Quick Stats
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span>Total Posts</span>
              <span class="font-weight-bold text-primary"><?php echo $total_posts; ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span>Scheduled</span>
              <span class="font-weight-bold text-success"><?php echo $scheduled_posts; ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span>Drafts</span>
              <span class="font-weight-bold text-warning"><?php echo $draft_posts; ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <span>Total Engagement</span>
              <span class="font-weight-bold text-info"><?php echo $total_engagement; ?></span>
            </div>
          </div>
        </div>

        <!-- Engagement Chart -->
        <div class="chart-container">
          <h6 class="mb-3">Engagement Over Time</h6>
          <div id="chart" style="height: 200px;"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Logout -->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Logout</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div id="overlay" style="display:none;">
            <div class="spinner"></div>
            <br/>Loading...
          </div>
          <p>Are you sure you want to logout?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancel</button>
          <a href="logout.php" class="logout btn btn-facebook">Logout</a>
        </div>
      </div>
    </div>
  </div>ntainer Fluid-->
      </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    <!-- Footer -->
  </div><!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="../morris/morris.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../js/ruang-admin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Engagement Chart
Morris.Bar({
  element : 'chart',
  data:[<?php echo $chart_data; ?>],
  xkey:'time',
  ykeys:['engagement'],
  labels:['Engagement'],
  hideHover:'auto',
  stacked:true,
  barColors: ['#1877f2'],
  gridTextColor: '#65676b',
  gridTextSize: 12
});

$(document).ready(function() {
  $('.logout').click(function(){
    $('#overlay').fadeIn().delay(2000).fadeOut();
  });

  // Auto-resize textarea
  $('.post-input').on('input', function() {
    this.style.height = 'auto';
    this.style.height = (this.scrollHeight) + 'px';
  });

  // Sidebar navigation
  $('.sidebar-item').click(function(e) {
    e.preventDefault();
    $('.sidebar-item').removeClass('active');
    $(this).addClass('active');
  });

  // Post creation
  $('.create-post .btn-facebook').click(function() {
    const postContent = $('.post-input').val().trim();
    if (postContent) {
      // Here you would typically send the post to your backend
      alert('Post created successfully! (This is a demo)');
      $('.post-input').val('');
      $('.post-input').css('height', 'auto');
    } else {
      alert('Please enter some content for your post.');
    }
  });

  // Real-time updates simulation
  setInterval(function() {
    // Simulate real-time updates
    $('.stat-number').each(function() {
      const current = parseInt($(this).text().replace(/,/g, ''));
      const change = Math.floor(Math.random() * 3) - 1; // -1, 0, or 1
      const newValue = Math.max(0, current + change);
      $(this).text(newValue.toLocaleString());
    });
  }, 30000); // Update every 30 seconds
});
</script>0).fadeOut();
  });
});<style>
#overlay {
  background: #ffffff;
  color: #666666;
  position: fixed;
  height: 100%;
  width: 100%;
  z-index: 5000;
  top: 0;
  left: 0;
  text-align: center;
  padding-top: 25%;
  opacity: .80;
}
.spinner {
  margin: 0 auto;
  height: 64px;
  width: 64px;
  animation: rotate 0.8s infinite linear;
  border: 5px solid var(--facebook-blue);
  border-right-color: transparent;
  border-radius: 50%;
}
@keyframes rotate {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Additional Facebook-style enhancements */
.facebook-card:hover {
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
  transition: box-shadow 0.2s;
}

.post-item:hover {
  background-color: #f8f9fa;
  transition: background-color 0.2s;
}

.stat-card .stat-number {
  background: linear-gradient(135deg, var(--facebook-blue), var(--facebook-dark-blue));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.btn-facebook:focus {
  box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.25);
}

.sidebar-item i {
  transition: transform 0.2s;
}

.sidebar-item:hover i {
  transform: scale(1.1);
}

/* Responsive design */
@media (max-width: 768px) {
  .facebook-sidebar {
    position: fixed;
    left: -250px;
    top: 60px;
    width: 250px;
    height: calc(100vh - 60px);
    z-index: 1000;
    transition: left 0.3s;
  }
  
  .facebook-sidebar.show {
    left: 0;
  }
  
  .col-md-7, .col-md-3 {
    margin-top: 20px;
  }
  
  .create-post .d-flex {
    flex-direction: column;
    align-items: flex-start !important;
  }
  
  .create-post .d-flex > div:last-child {
    margin-top: 10px;
  }
}

/* Animation for loading states */
@keyframes pulse {
  0% { opacity: 1; }
  50% { opacity: 0.5; }
  100% { opacity: 1; }
}

.loading {
  animation: pulse 1.5s infinite;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: var(--facebook-gray);
}

::-webkit-scrollbar-thumb {
  background: var(--facebook-dark-gray);
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: var(--facebook-blue);
}
</style>transform: rotate(360deg); }
}
</style>
</body>
</html>


