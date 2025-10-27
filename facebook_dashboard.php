<?php 
include 'connection.php'; 
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: index.php");
   exit();
}

// ===== FETCH FACEBOOK METRICS =====
// Mock data for demonstration - in real implementation, these would come from Facebook API
$total_posts = 156;
$total_likes = 12543;
$total_comments = 892;
$total_shares = 456;
$page_followers = 8934;
$engagement_rate = 4.2;
$reach_this_week = 12567;
$impressions_this_week = 45678;

// Recent posts data
$recent_posts = [
    ['id' => 1, 'content' => 'New product launch announcement!', 'likes' => 234, 'comments' => 45, 'shares' => 12, 'date' => '2024-01-15'],
    ['id' => 2, 'content' => 'Behind the scenes of our manufacturing process', 'likes' => 189, 'comments' => 23, 'shares' => 8, 'date' => '2024-01-14'],
    ['id' => 3, 'content' => 'Customer testimonial video', 'likes' => 156, 'comments' => 34, 'shares' => 15, 'date' => '2024-01-13'],
    ['id' => 4, 'content' => 'Weekly industry insights', 'likes' => 98, 'comments' => 12, 'shares' => 5, 'date' => '2024-01-12'],
    ['id' => 5, 'content' => 'Product comparison chart', 'likes' => 267, 'comments' => 67, 'shares' => 23, 'date' => '2024-01-11']
];

// Chart data for engagement over time
$chart_data = '';
$engagement_data = [
    ['time' => 'Jan 8', 'likes' => 120, 'comments' => 45, 'shares' => 23],
    ['time' => 'Jan 9', 'likes' => 135, 'comments' => 52, 'shares' => 28],
    ['time' => 'Jan 10', 'likes' => 98, 'comments' => 38, 'shares' => 19],
    ['time' => 'Jan 11', 'likes' => 156, 'comments' => 67, 'shares' => 34],
    ['time' => 'Jan 12', 'likes' => 189, 'comments' => 45, 'shares' => 28],
    ['time' => 'Jan 13', 'likes' => 234, 'comments' => 78, 'shares' => 42],
    ['time' => 'Jan 14', 'likes' => 198, 'comments' => 56, 'shares' => 31]
];

foreach ($engagement_data as $row) {
    $chart_data .= "{ time:'".$row['time']."', likes:".$row['likes'].", comments:".$row['comments'].", shares:".$row['shares']."}, ";
}
$chart_data = rtrim($chart_data, ", ");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <title>Facebook Dashboard - Product Scanner</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.min.css" rel="stylesheet">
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
    
    .metric-card {
      background: linear-gradient(135deg, var(--facebook-blue), var(--facebook-dark-blue));
      color: white;
      border-radius: 12px;
    }
    
    .metric-card .card-body {
      padding: 1.5rem;
    }
    
    .metric-value {
      font-size: 2.5rem;
      font-weight: bold;
      margin: 0;
    }
    
    .metric-label {
      font-size: 0.9rem;
      opacity: 0.9;
      margin: 0;
    }
    
    .metric-icon {
      font-size: 2rem;
      opacity: 0.8;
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
    
    .engagement-chart {
      height: 300px;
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
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .chart-container {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .recent-posts {
      max-height: 500px;
      overflow-y: auto;
    }
    
    .post-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem;
      background: white;
      border-radius: 8px;
      margin-bottom: 0.5rem;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }
    
    .post-content {
      flex: 1;
    }
    
    .post-stats {
      display: flex;
      gap: 1rem;
      color: var(--facebook-dark-gray);
    }
    
    .stat-item {
      text-align: center;
    }
    
    .stat-number {
      font-weight: bold;
      color: var(--facebook-blue);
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
            <i class="fab fa-facebook text-primary"></i> Facebook Dashboard
          </h4>
        </div>
        <nav class="nav flex-column">
          <a class="nav-link active" href="#overview">
            <i class="fas fa-chart-line me-2"></i> Overview
          </a>
          <a class="nav-link" href="#posts">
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
            <i class="fab fa-facebook text-primary me-2"></i>Facebook Dashboard
          </h1>
          <div>
            <button class="btn facebook-btn me-2">
              <i class="fas fa-plus me-1"></i> Create Post
            </button>
            <button class="btn btn-outline-primary">
              <i class="fas fa-sync me-1"></i> Refresh Data
            </button>
          </div>
        </div>

        <!-- Metrics Cards -->
        <div class="stats-grid">
          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Total Posts</p>
                  <h3 class="metric-value"><?php echo $total_posts; ?></h3>
                </div>
                <i class="fas fa-edit metric-icon"></i>
              </div>
            </div>
          </div>

          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Page Followers</p>
                  <h3 class="metric-value"><?php echo number_format($page_followers); ?></h3>
                </div>
                <i class="fas fa-users metric-icon"></i>
              </div>
            </div>
          </div>

          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Total Likes</p>
                  <h3 class="metric-value"><?php echo number_format($total_likes); ?></h3>
                </div>
                <i class="fas fa-heart metric-icon"></i>
              </div>
            </div>
          </div>

          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Engagement Rate</p>
                  <h3 class="metric-value"><?php echo $engagement_rate; ?>%</h3>
                </div>
                <i class="fas fa-chart-line metric-icon"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Charts and Analytics -->
        <div class="row mb-4">
          <div class="col-lg-8">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-chart-line text-primary me-2"></i>Engagement Over Time
              </h5>
              <canvas id="engagementChart" class="engagement-chart"></canvas>
            </div>
          </div>
          
          <div class="col-lg-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-chart-pie text-primary me-2"></i>Engagement Breakdown
              </h5>
              <canvas id="engagementPieChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Recent Posts and Quick Stats -->
        <div class="row">
          <div class="col-lg-8">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-list text-primary me-2"></i>Recent Posts
              </h5>
              <div class="recent-posts">
                <?php foreach ($recent_posts as $post): ?>
                <div class="post-item">
                  <div class="post-content">
                    <h6 class="mb-1"><?php echo htmlspecialchars($post['content']); ?></h6>
                    <small class="text-muted"><?php echo date('M j, Y', strtotime($post['date'])); ?></small>
                  </div>
                  <div class="post-stats">
                    <div class="stat-item">
                      <div class="stat-number"><?php echo $post['likes']; ?></div>
                      <small>Likes</small>
                    </div>
                    <div class="stat-item">
                      <div class="stat-number"><?php echo $post['comments']; ?></div>
                      <small>Comments</small>
                    </div>
                    <div class="stat-item">
                      <div class="stat-number"><?php echo $post['shares']; ?></div>
                      <small>Shares</small>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-tachometer-alt text-primary me-2"></i>Quick Stats
              </h5>
              <div class="row text-center">
                <div class="col-6 mb-3">
                  <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($total_comments); ?></div>
                    <small>Total Comments</small>
                  </div>
                </div>
                <div class="col-6 mb-3">
                  <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($total_shares); ?></div>
                    <small>Total Shares</small>
                  </div>
                </div>
                <div class="col-6 mb-3">
                  <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($reach_this_week); ?></div>
                    <small>Reach This Week</small>
                  </div>
                </div>
                <div class="col-6 mb-3">
                  <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($impressions_this_week); ?></div>
                    <small>Impressions</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <script>
    // Engagement Line Chart
    const ctx = document.getElementById('engagementChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan 8', 'Jan 9', 'Jan 10', 'Jan 11', 'Jan 12', 'Jan 13', 'Jan 14'],
        datasets: [{
          label: 'Likes',
          data: [120, 135, 98, 156, 189, 234, 198],
          borderColor: '#1877f2',
          backgroundColor: 'rgba(24, 119, 242, 0.1)',
          tension: 0.4
        }, {
          label: 'Comments',
          data: [45, 52, 38, 67, 45, 78, 56],
          borderColor: '#42b883',
          backgroundColor: 'rgba(66, 184, 131, 0.1)',
          tension: 0.4
        }, {
          label: 'Shares',
          data: [23, 28, 19, 34, 28, 42, 31],
          borderColor: '#ff6b6b',
          backgroundColor: 'rgba(255, 107, 107, 0.1)',
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
          }
        },
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });

    // Engagement Pie Chart
    const pieCtx = document.getElementById('engagementPieChart').getContext('2d');
    new Chart(pieCtx, {
      type: 'doughnut',
      data: {
        labels: ['Likes', 'Comments', 'Shares'],
        datasets: [{
          data: [<?php echo $total_likes; ?>, <?php echo $total_comments; ?>, <?php echo $total_shares; ?>],
          backgroundColor: [
            '#1877f2',
            '#42b883',
            '#ff6b6b'
          ],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
          }
        }
      }
    });

    // Sidebar navigation
    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.sidebar .nav-link').forEach(l => l.classList.remove('active'));
        this.classList.add('active');
      });
    });
  </script>
</body>
</html>