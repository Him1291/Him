<?php 
include 'connection.php'; 
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: index.php");
   exit();
}

// Sample analytics data
$analytics_data = [
    'page_views' => 45678,
    'page_views_change' => 12.5,
    'unique_visitors' => 23456,
    'unique_visitors_change' => 8.3,
    'avg_session_duration' => 180, // seconds
    'bounce_rate' => 35.2,
    'bounce_rate_change' => -5.1,
    'conversion_rate' => 2.8,
    'conversion_rate_change' => 15.7
];

$traffic_sources = [
    ['source' => 'Direct', 'visitors' => 12345, 'percentage' => 52.6],
    ['source' => 'Social Media', 'visitors' => 6789, 'percentage' => 28.9],
    ['source' => 'Search Engines', 'visitors' => 2345, 'percentage' => 10.0],
    ['source' => 'Referrals', 'visitors' => 1234, 'percentage' => 5.3],
    ['source' => 'Email', 'visitors' => 743, 'percentage' => 3.2]
];

$top_posts = [
    [
        'title' => 'New Product Launch Announcement',
        'reach' => 12567,
        'engagement' => 892,
        'clicks' => 456,
        'date' => '2024-01-15',
        'type' => 'video'
    ],
    [
        'title' => 'Behind the Scenes Manufacturing',
        'reach' => 9876,
        'engagement' => 567,
        'clicks' => 234,
        'date' => '2024-01-14',
        'type' => 'image'
    ],
    [
        'title' => 'Customer Testimonial Video',
        'reach' => 8765,
        'engagement' => 678,
        'clicks' => 345,
        'date' => '2024-01-13',
        'type' => 'video'
    ],
    [
        'title' => 'Weekly Industry Insights',
        'reach' => 6543,
        'engagement' => 234,
        'clicks' => 123,
        'date' => '2024-01-12',
        'type' => 'link'
    ],
    [
        'title' => 'Product Comparison Chart',
        'reach' => 5432,
        'engagement' => 345,
        'clicks' => 189,
        'date' => '2024-01-11',
        'type' => 'image'
    ]
];

$engagement_timeline = [
    ['date' => '2024-01-08', 'likes' => 120, 'comments' => 45, 'shares' => 23, 'clicks' => 67],
    ['date' => '2024-01-09', 'likes' => 135, 'comments' => 52, 'shares' => 28, 'clicks' => 78],
    ['date' => '2024-01-10', 'likes' => 98, 'comments' => 38, 'shares' => 19, 'clicks' => 45],
    ['date' => '2024-01-11', 'likes' => 156, 'comments' => 67, 'shares' => 34, 'clicks' => 89],
    ['date' => '2024-01-12', 'likes' => 189, 'comments' => 45, 'shares' => 28, 'clicks' => 67],
    ['date' => '2024-01-13', 'likes' => 234, 'comments' => 78, 'shares' => 42, 'clicks' => 123],
    ['date' => '2024-01-14', 'likes' => 198, 'comments' => 56, 'shares' => 31, 'clicks' => 98]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <title>Facebook Analytics - Product Scanner</title>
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
    
    .chart-container {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 1.5rem;
    }
    
    .change-positive {
      color: #28a745;
    }
    
    .change-negative {
      color: #dc3545;
    }
    
    .change-neutral {
      color: var(--facebook-dark-gray);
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
      align-items-center;
      margin-bottom: 1rem;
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
    
    .traffic-source-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem 0;
      border-bottom: 1px solid #eee;
    }
    
    .traffic-source-item:last-child {
      border-bottom: none;
    }
    
    .progress-custom {
      height: 8px;
      border-radius: 4px;
      background-color: #f0f2f5;
    }
    
    .progress-bar-custom {
      background: linear-gradient(90deg, var(--facebook-blue), var(--facebook-dark-blue));
      border-radius: 4px;
    }
    
    .analytics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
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
          <a class="nav-link" href="facebook_posts.php">
            <i class="fas fa-edit me-2"></i> Posts
          </a>
          <a class="nav-link active" href="facebook_analytics.php">
            <i class="fas fa-chart-bar me-2"></i> Analytics
          </a>
          <a class="nav-link" href="facebook_audience.php">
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
            <i class="fas fa-chart-bar text-primary me-2"></i>Facebook Analytics
          </h1>
          <div>
            <button class="btn facebook-btn me-2">
              <i class="fas fa-download me-1"></i> Export Report
            </button>
            <button class="btn btn-outline-primary">
              <i class="fas fa-sync me-1"></i> Refresh Data
            </button>
          </div>
        </div>

        <!-- Key Metrics -->
        <div class="analytics-grid">
          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Page Views</p>
                  <h3 class="metric-value"><?php echo number_format($analytics_data['page_views']); ?></h3>
                  <small class="opacity-75">
                    <i class="fas fa-arrow-up me-1"></i>
                    <?php echo $analytics_data['page_views_change']; ?>% vs last week
                  </small>
                </div>
                <i class="fas fa-eye metric-icon"></i>
              </div>
            </div>
          </div>

          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Unique Visitors</p>
                  <h3 class="metric-value"><?php echo number_format($analytics_data['unique_visitors']); ?></h3>
                  <small class="opacity-75">
                    <i class="fas fa-arrow-up me-1"></i>
                    <?php echo $analytics_data['unique_visitors_change']; ?>% vs last week
                  </small>
                </div>
                <i class="fas fa-users metric-icon"></i>
              </div>
            </div>
          </div>

          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Avg. Session</p>
                  <h3 class="metric-value"><?php echo floor($analytics_data['avg_session_duration'] / 60); ?>m</h3>
                  <small class="opacity-75">
                    <?php echo $analytics_data['avg_session_duration'] % 60; ?>s average
                  </small>
                </div>
                <i class="fas fa-clock metric-icon"></i>
              </div>
            </div>
          </div>

          <div class="card metric-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="metric-label">Conversion Rate</p>
                  <h3 class="metric-value"><?php echo $analytics_data['conversion_rate']; ?>%</h3>
                  <small class="opacity-75">
                    <i class="fas fa-arrow-up me-1"></i>
                    <?php echo $analytics_data['conversion_rate_change']; ?>% vs last week
                  </small>
                </div>
                <i class="fas fa-target metric-icon"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
          <div class="col-lg-8">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-chart-line text-primary me-2"></i>Engagement Timeline
              </h5>
              <canvas id="engagementChart" style="height: 300px;"></canvas>
            </div>
          </div>
          
          <div class="col-lg-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-chart-pie text-primary me-2"></i>Traffic Sources
              </h5>
              <canvas id="trafficChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Detailed Analytics -->
        <div class="row">
          <!-- Traffic Sources Detail -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-globe text-primary me-2"></i>Traffic Sources Breakdown
              </h5>
              <?php foreach ($traffic_sources as $source): ?>
              <div class="traffic-source-item">
                <div>
                  <strong><?php echo $source['source']; ?></strong>
                  <small class="text-muted d-block"><?php echo number_format($source['visitors']); ?> visitors</small>
                </div>
                <div class="text-end">
                  <strong><?php echo $source['percentage']; ?>%</strong>
                  <div class="progress progress-custom mt-1" style="width: 100px;">
                    <div class="progress-bar progress-bar-custom" style="width: <?php echo $source['percentage']; ?>%"></div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Top Performing Posts -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-trophy text-primary me-2"></i>Top Performing Posts
              </h5>
              <?php foreach ($top_posts as $index => $post): ?>
              <div class="post-item">
                <div class="post-header">
                  <div class="d-flex align-items-center">
                    <span class="badge bg-primary me-2">#<?php echo $index + 1; ?></span>
                    <span class="text-muted">
                      <?php if ($post['type'] == 'video'): ?>
                        <i class="fas fa-video text-danger"></i>
                      <?php elseif ($post['type'] == 'image'): ?>
                        <i class="fas fa-image text-success"></i>
                      <?php else: ?>
                        <i class="fas fa-link text-warning"></i>
                      <?php endif; ?>
                      <?php echo ucfirst($post['type']); ?>
                    </span>
                  </div>
                  <small class="text-muted"><?php echo date('M j', strtotime($post['date'])); ?></small>
                </div>
                
                <h6 class="mb-2"><?php echo htmlspecialchars($post['title']); ?></h6>
                
                <div class="post-stats">
                  <div class="stat-item">
                    <i class="fas fa-eye text-primary"></i>
                    <span><?php echo number_format($post['reach']); ?> reach</span>
                  </div>
                  <div class="stat-item">
                    <i class="fas fa-heart text-danger"></i>
                    <span><?php echo number_format($post['engagement']); ?> engagement</span>
                  </div>
                  <div class="stat-item">
                    <i class="fas fa-mouse-pointer text-success"></i>
                    <span><?php echo number_format($post['clicks']); ?> clicks</span>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Performance Insights -->
        <div class="row">
          <div class="col-12">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-lightbulb text-primary me-2"></i>Performance Insights
              </h5>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <div class="card border-left-success">
                    <div class="card-body">
                      <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                          <i class="fas fa-chart-line fa-2x text-success"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h6 class="mb-1">Growing Engagement</h6>
                          <p class="text-muted mb-0">Your engagement rate has increased by 15.7% this week.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div class="card border-left-info">
                    <div class="card-body">
                      <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                          <i class="fas fa-video fa-2x text-info"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h6 class="mb-1">Video Content Performs Best</h6>
                          <p class="text-muted mb-0">Video posts generate 40% more engagement than other content types.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div class="card border-left-warning">
                    <div class="card-body">
                      <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                          <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h6 class="mb-1">Optimal Posting Time</h6>
                          <p class="text-muted mb-0">Posts published at 2-4 PM get 25% more engagement.</p>
                        </div>
                      </div>
                    </div>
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
    // Engagement Timeline Chart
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
        }, {
          label: 'Clicks',
          data: [67, 78, 45, 89, 67, 123, 98],
          borderColor: '#ffc107',
          backgroundColor: 'rgba(255, 193, 7, 0.1)',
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

    // Traffic Sources Chart
    const trafficCtx = document.getElementById('trafficChart').getContext('2d');
    new Chart(trafficCtx, {
      type: 'doughnut',
      data: {
        labels: ['Direct', 'Social Media', 'Search Engines', 'Referrals', 'Email'],
        datasets: [{
          data: [52.6, 28.9, 10.0, 5.3, 3.2],
          backgroundColor: [
            '#1877f2',
            '#42b883',
            '#ff6b6b',
            '#ffc107',
            '#6c757d'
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
  </script>
</body>
</html>