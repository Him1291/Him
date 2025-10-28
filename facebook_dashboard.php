<?php 
include '../connection.php'; 
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

$fbPageId = isset($_SESSION['fb_page_id']) ? $_SESSION['fb_page_id'] : '';
$fbAccessToken = isset($_SESSION['fb_access_token']) ? $_SESSION['fb_access_token'] : '';
$errors = [];
$pageInfo = null;
$posts = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['save_facebook'])) {
    $fbPageId = trim($_POST['fb_page_id'] ?? '');
    $fbAccessToken = trim($_POST['fb_access_token'] ?? '');
    if ($fbPageId === '' || $fbAccessToken === '') {
      $errors[] = 'Page ID and Access Token are required.';
    } else {
      $_SESSION['fb_page_id'] = $fbPageId;
      $_SESSION['fb_access_token'] = $fbAccessToken;
    }
  } elseif (isset($_POST['clear_facebook'])) {
    unset($_SESSION['fb_page_id'], $_SESSION['fb_access_token']);
    $fbPageId = '';
    $fbAccessToken = '';
  }
}

function fetchGraph(string $url, ?string &$err = null): ?array {
  if (!function_exists('curl_init')) {
    $err = 'cURL is not available on this server.';
    return null;
  }
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_TIMEOUT, 15);
  curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
  $resp = curl_exec($ch);
  if ($resp === false) {
    $err = curl_error($ch);
    curl_close($ch);
    return null;
  }
  $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);
  $data = json_decode($resp, true);
  if ($httpCode >= 400) {
    $err = isset($data['error']['message']) ? $data['error']['message'] : ('HTTP ' . $httpCode);
    return null;
  }
  return is_array($data) ? $data : null;
}

if ($fbPageId && $fbAccessToken) {
  $pageFields = 'name,fan_count,followers_count,link';
  $pageUrl = 'https://graph.facebook.com/v18.0/' . rawurlencode($fbPageId) . '?fields=' . $pageFields . '&access_token=' . rawurlencode($fbAccessToken);
  $pageInfo = fetchGraph($pageUrl, $errPage);
  if (!$pageInfo) {
    $errors[] = 'Page info error: ' . htmlspecialchars((string)$errPage, ENT_QUOTES, 'UTF-8');
  }

  $postsFields = 'message,created_time,permalink_url,full_picture,shares,likes.summary(true),comments.summary(true)';
  $postsUrl = 'https://graph.facebook.com/v18.0/' . rawurlencode($fbPageId) . '/posts?fields=' . $postsFields . '&limit=10&access_token=' . rawurlencode($fbAccessToken);
  $postsResp = fetchGraph($postsUrl, $errPosts);
  if (!$postsResp) {
    $errors[] = 'Posts error: ' . htmlspecialchars((string)$errPosts, ENT_QUOTES, 'UTF-8');
  } else {
    $posts = $postsResp['data'] ?? [];
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="../img/logo/logo.png" rel="icon">
  <title>Facebook Dashboard - Product Scanner</title>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="../css/ruang-admin.min.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>

<body id="page-top">
  <div id="wrapper">
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    <!-- Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
        <?php include 'includes/navbar.php'; ?>
        <!-- Topbar -->

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Facebook Dashboard</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Facebook</li>
            </ol>
          </div>

          <?php if (!empty($errors)) { ?>
            <div class="alert alert-danger">
              <?php foreach ($errors as $e) { echo '<div>' . $e . '</div>'; } ?>
            </div>
          <?php } ?>

          <!-- Connection Settings -->
          <div class="row mb-3">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Connection</h6>
                </div>
                <div class="card-body">
                  <form method="POST">
                    <div class="form-row">
                      <div class="form-group col-md-4">
                        <label><b>Facebook Page ID</b></label>
                        <input type="text" class="form-control" name="fb_page_id" placeholder="e.g. 1234567890" value="<?php echo htmlspecialchars($fbPageId, ENT_QUOTES, 'UTF-8'); ?>">
                      </div>
                      <div class="form-group col-md-8">
                        <label><b>Page Access Token</b></label>
                        <input type="password" class="form-control" name="fb_access_token" placeholder="EAAG..." value="<?php echo htmlspecialchars($fbAccessToken, ENT_QUOTES, 'UTF-8'); ?>">
                      </div>
                    </div>
                    <div class="d-flex">
                      <button type="submit" name="save_facebook" class="btn btn-primary mr-2">Save</button>
                      <button type="submit" name="clear_facebook" class="btn btn-outline-secondary">Clear</button>
                    </div>
                    <small class="form-text text-muted mt-2">Provide a valid Page Access Token with permissions to read page insights and posts.</small>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <?php if ($fbPageId && $fbAccessToken && $pageInfo) { ?>
          <!-- Metrics -->
          <div class="row mb-3">
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Page Likes</div>
                      <div class="h3 mb-0 font-weight-bold text-gray-800"><?php echo number_format((int)($pageInfo['fan_count'] ?? 0)); ?></div>
                    </div>
                    <div class="col-auto">
                      <i class="fa fa-thumbs-up fa-2x text-primary"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Followers</div>
                      <div class="h3 mb-0 font-weight-bold text-gray-800"><?php echo isset($pageInfo['followers_count']) ? number_format((int)$pageInfo['followers_count']) : 'N/A'; ?></div>
                    </div>
                    <div class="col-auto">
                      <i class="fa fa-user-friends fa-2x text-success"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-6 col-md-12 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                    <div>
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Page</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($pageInfo['name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <?php if (!empty($pageInfo['link'])) { ?>
                      <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($pageInfo['link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">Open Page</a>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Posts -->
          <div class="row">
            <div class="col-lg-12">
              <div class="card shadow mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Recent Posts</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Date</th>
                          <th>Message</th>
                          <th>Likes</th>
                          <th>Comments</th>
                          <th>Shares</th>
                          <th>Link</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (empty($posts)) { ?>
                          <tr><td colspan="6" class="text-center text-muted">No posts found.</td></tr>
                        <?php } ?>
                        <?php foreach ($posts as $p) {
                          $created = isset($p['created_time']) ? date('Y-m-d H:i', strtotime($p['created_time'])) : '-';
                          $message = isset($p['message']) ? $p['message'] : '';
                          $likes = isset($p['likes']['summary']['total_count']) ? (int)$p['likes']['summary']['total_count'] : 0;
                          $comments = isset($p['comments']['summary']['total_count']) ? (int)$p['comments']['summary']['total_count'] : 0;
                          $shares = isset($p['shares']['count']) ? (int)$p['shares']['count'] : 0;
                          $link = $p['permalink_url'] ?? '';
                        ?>
                          <tr>
                            <td><?php echo htmlspecialchars($created, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td style="max-width: 480px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>">
                              <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td><?php echo number_format($likes); ?></td>
                            <td><?php echo number_format($comments); ?></td>
                            <td><?php echo number_format($shares); ?></td>
                            <td>
                              <?php if ($link) { ?>
                                <a href="<?php echo htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View</a>
                              <?php } else { echo '-'; } ?>
                            </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php } else { ?>
            <div class="alert alert-info">Enter your Facebook Page ID and Access Token to load data.</div>
          <?php } ?>

          <!-- Modal Logout -->
          <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Ohh No!</h5>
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
                  <a href="logout.php" class="logout btn btn-primary">Logout</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!---Container Fluid-->
      </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    <!-- Footer -->
  </div>

  <!-- Scripts -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="../js/ruang-admin.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.logout').click(function(){
        $('#overlay').fadeIn().delay(2000).fadeOut();
      });
    });
  </script>

  <style>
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
    border: 5px solid firebrick;
    border-right-color: transparent;
    border-radius: 50%;
  }
  @keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
  </style>
</body>
</html>
