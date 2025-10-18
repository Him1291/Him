<?php 
include 'connection.php'; 
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: index.php");
   exit();
}

// Sample audience data
$audience_stats = [
    'total_followers' => 8934,
    'new_followers_this_week' => 234,
    'followers_growth_rate' => 2.7,
    'active_followers' => 4567,
    'engagement_rate' => 4.2,
    'reach_this_week' => 12567,
    'impressions_this_week' => 45678
];

$demographics = [
    'age_groups' => [
        ['age' => '18-24', 'percentage' => 25, 'count' => 2234],
        ['age' => '25-34', 'percentage' => 35, 'count' => 3127],
        ['age' => '35-44', 'percentage' => 22, 'count' => 1965],
        ['age' => '45-54', 'percentage' => 12, 'count' => 1072],
        ['age' => '55+', 'percentage' => 6, 'count' => 536]
    ],
    'gender' => [
        ['gender' => 'Male', 'percentage' => 58, 'count' => 5182],
        ['gender' => 'Female', 'percentage' => 42, 'count' => 3752]
    ],
    'top_cities' => [
        ['city' => 'New York', 'followers' => 1234, 'percentage' => 13.8],
        ['city' => 'Los Angeles', 'followers' => 987, 'percentage' => 11.1],
        ['city' => 'Chicago', 'followers' => 756, 'percentage' => 8.5],
        ['city' => 'Houston', 'followers' => 634, 'percentage' => 7.1],
        ['city' => 'Phoenix', 'followers' => 523, 'percentage' => 5.9]
    ],
    'interests' => [
        ['interest' => 'Technology', 'percentage' => 45, 'count' => 4020],
        ['interest' => 'Business', 'percentage' => 38, 'count' => 3395],
        ['interest' => 'Science', 'percentage' => 32, 'count' => 2859],
        ['interest' => 'Education', 'percentage' => 28, 'count' => 2502],
        ['interest' => 'Health', 'percentage' => 24, 'count' => 2144]
    ]
];

$engagement_metrics = [
    ['metric' => 'Page Likes', 'current' => 8934, 'previous' => 8700, 'change' => 2.7],
    ['metric' => 'Post Reach', 'current' => 12567, 'previous' => 11890, 'change' => 5.7],
    ['metric' => 'Post Impressions', 'current' => 45678, 'previous' => 42345, 'change' => 7.9],
    ['metric' => 'Engagement', 'current' => 1892, 'previous' => 1756, 'change' => 7.7],
    ['metric' => 'Video Views', 'current' => 3456, 'previous' => 3123, 'change' => 10.7],
    ['metric' => 'Link Clicks', 'current' => 567, 'previous' => 523, 'change' => 8.4]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <title>Facebook Audience - Product Scanner</title>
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
    
    .demographic-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem 0;
      border-bottom: 1px solid #eee;
    }
    
    .demographic-item:last-child {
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
    
    .change-positive {
      color: #28a745;
    }
    
    .change-negative {
      color: #dc3545;
    }
    
    .change-neutral {
      color: var(--facebook-dark-gray);
    }
    
    .insight-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .insight-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
    }
    
    .insight-icon.primary {
      background-color: rgba(24, 119, 242, 0.1);
      color: var(--facebook-blue);
    }
    
    .insight-icon.success {
      background-color: rgba(40, 167, 69, 0.1);
      color: #28a745;
    }
    
    .insight-icon.warning {
      background-color: rgba(255, 193, 7, 0.1);
      color: #ffc107;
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
          <a class="nav-link" href="#analytics">
            <i class="fas fa-chart-bar me-2"></i> Analytics
          </a>
          <a class="nav-link active" href="facebook_audience.php">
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
            <i class="fas fa-users text-primary me-2"></i>Audience Insights
          </h1>
          <div>
            <button class="btn facebook-btn me-2">
              <i class="fas fa-download me-1"></i> Export Data
            </button>
            <button class="btn btn-outline-primary">
              <i class="fas fa-sync me-1"></i> Refresh
            </button>
          </div>
        </div>

        <!-- Key Metrics -->
        <div class="row mb-4">
          <div class="col-xl-3 col-md-6 mb-3">
            <div class="card metric-card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <p class="metric-label">Total Followers</p>
                    <h3 class="metric-value"><?php echo number_format($audience_stats['total_followers']); ?></h3>
                  </div>
                  <i class="fas fa-users metric-icon"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 mb-3">
            <div class="card metric-card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <p class="metric-label">New This Week</p>
                    <h3 class="metric-value">+<?php echo number_format($audience_stats['new_followers_this_week']); ?></h3>
                  </div>
                  <i class="fas fa-user-plus metric-icon"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 mb-3">
            <div class="card metric-card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <p class="metric-label">Growth Rate</p>
                    <h3 class="metric-value"><?php echo $audience_stats['followers_growth_rate']; ?>%</h3>
                  </div>
                  <i class="fas fa-chart-line metric-icon"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 mb-3">
            <div class="card metric-card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <p class="metric-label">Engagement Rate</p>
                    <h3 class="metric-value"><?php echo $audience_stats['engagement_rate']; ?>%</h3>
                  </div>
                  <i class="fas fa-heart metric-icon"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Demographics and Engagement -->
        <div class="row">
          <!-- Age Demographics -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-chart-pie text-primary me-2"></i>Age Demographics
              </h5>
              <canvas id="ageChart"></canvas>
            </div>
          </div>

          <!-- Gender Distribution -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-venus-mars text-primary me-2"></i>Gender Distribution
              </h5>
              <canvas id="genderChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Detailed Demographics -->
        <div class="row">
          <!-- Age Groups Detail -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-users text-primary me-2"></i>Age Groups Breakdown
              </h5>
              <?php foreach ($demographics['age_groups'] as $age_group): ?>
              <div class="demographic-item">
                <div>
                  <strong><?php echo $age_group['age']; ?></strong>
                  <small class="text-muted d-block"><?php echo number_format($age_group['count']); ?> followers</small>
                </div>
                <div class="text-end">
                  <strong><?php echo $age_group['percentage']; ?>%</strong>
                  <div class="progress progress-custom mt-1" style="width: 100px;">
                    <div class="progress-bar progress-bar-custom" style="width: <?php echo $age_group['percentage']; ?>%"></div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Top Cities -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-map-marker-alt text-primary me-2"></i>Top Cities
              </h5>
              <?php foreach ($demographics['top_cities'] as $city): ?>
              <div class="demographic-item">
                <div>
                  <strong><?php echo $city['city']; ?></strong>
                  <small class="text-muted d-block"><?php echo number_format($city['followers']); ?> followers</small>
                </div>
                <div class="text-end">
                  <strong><?php echo $city['percentage']; ?>%</strong>
                  <div class="progress progress-custom mt-1" style="width: 100px;">
                    <div class="progress-bar progress-bar-custom" style="width: <?php echo $city['percentage']; ?>%"></div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Interests and Engagement Metrics -->
        <div class="row">
          <!-- Interests -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-heart text-primary me-2"></i>Top Interests
              </h5>
              <?php foreach ($demographics['interests'] as $interest): ?>
              <div class="demographic-item">
                <div>
                  <strong><?php echo $interest['interest']; ?></strong>
                  <small class="text-muted d-block"><?php echo number_format($interest['count']); ?> followers</small>
                </div>
                <div class="text-end">
                  <strong><?php echo $interest['percentage']; ?>%</strong>
                  <div class="progress progress-custom mt-1" style="width: 100px;">
                    <div class="progress-bar progress-bar-custom" style="width: <?php echo $interest['percentage']; ?>%"></div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Engagement Metrics -->
          <div class="col-lg-6 mb-4">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-chart-bar text-primary me-2"></i>Engagement Metrics
              </h5>
              <?php foreach ($engagement_metrics as $metric): ?>
              <div class="demographic-item">
                <div>
                  <strong><?php echo $metric['metric']; ?></strong>
                  <small class="text-muted d-block">Current: <?php echo number_format($metric['current']); ?></small>
                </div>
                <div class="text-end">
                  <span class="<?php echo $metric['change'] > 0 ? 'change-positive' : ($metric['change'] < 0 ? 'change-negative' : 'change-neutral'); ?>">
                    <i class="fas fa-arrow-<?php echo $metric['change'] > 0 ? 'up' : ($metric['change'] < 0 ? 'down' : 'right'); ?> me-1"></i>
                    <?php echo abs($metric['change']); ?>%
                  </span>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Insights -->
        <div class="row">
          <div class="col-12">
            <div class="chart-container">
              <h5 class="mb-3">
                <i class="fas fa-lightbulb text-primary me-2"></i>Audience Insights
              </h5>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <div class="insight-card">
                    <div class="d-flex align-items-center">
                      <div class="insight-icon primary">
                        <i class="fas fa-chart-line"></i>
                      </div>
                      <div>
                        <h6 class="mb-1">Growing Audience</h6>
                        <p class="text-muted mb-0">Your audience is growing at a healthy rate of 2.7% this week.</p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div class="insight-card">
                    <div class="d-flex align-items-center">
                      <div class="insight-icon success">
                        <i class="fas fa-users"></i>
                      </div>
                      <div>
                        <h6 class="mb-1">Engaged Community</h6>
                        <p class="text-muted mb-0">4.2% engagement rate shows an active and interested audience.</p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div class="insight-card">
                    <div class="d-flex align-items-center">
                      <div class="insight-icon warning">
                        <i class="fas fa-target"></i>
                      </div>
                      <div>
                        <h6 class="mb-1">Target Demographics</h6>
                        <p class="text-muted mb-0">Focus on 25-34 age group as they represent 35% of your audience.</p>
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
    // Age Demographics Chart
    const ageCtx = document.getElementById('ageChart').getContext('2d');
    new Chart(ageCtx, {
      type: 'doughnut',
      data: {
        labels: ['18-24', '25-34', '35-44', '45-54', '55+'],
        datasets: [{
          data: [25, 35, 22, 12, 6],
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

    // Gender Distribution Chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
      type: 'pie',
      data: {
        labels: ['Male', 'Female'],
        datasets: [{
          data: [58, 42],
          backgroundColor: [
            '#1877f2',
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
  </script>
</body>
</html>