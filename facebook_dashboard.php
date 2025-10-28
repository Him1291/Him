<?php 
// facebook_dashboard.php
include '../connection.php'; 
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: index.php");
   exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="../img/logo/logo.png" rel="icon">
  <title>Facebook Dashboard</title>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="../css/ruang-admin.min.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
  <style>
    .kpi-card .h2 { font-weight: 700; }
    .post-card { min-height: 160px; }
    .text-truncate-3 {
      display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
    }
  </style>
</head>
<body id="page-top">
  <div id="wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include 'includes/navbar.php'; ?>

        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Facebook Dashboard</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Facebook</li>
            </ol>
          </div>

          <!-- KPIs -->
          <div class="row" id="kpis">
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100 kpi-card">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Page Likes</div>
                      <div class="h2 mb-0 font-weight-bold text-gray-800" id="kpi_likes">--</div>
                    </div>
                    <div class="col-auto">
                      <i class="fab fa-facebook fa-2x text-primary"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100 kpi-card">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">Followers</div>
                      <div class="h2 mb-0 font-weight-bold text-gray-800" id="kpi_followers">--</div>
                    </div>
                    <div class="col-auto">
                      <i class="fa fa-user-friends fa-2x text-success"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100 kpi-card">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">30d Impressions</div>
                      <div class="h2 mb-0 font-weight-bold text-gray-800" id="kpi_impressions">--</div>
                    </div>
                    <div class="col-auto">
                      <i class="fa fa-eye fa-2x text-info"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100 kpi-card">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">30d Engaged Users</div>
                      <div class="h2 mb-0 font-weight-bold text-gray-800" id="kpi_engaged">--</div>
                    </div>
                    <div class="col-auto">
                      <i class="fa fa-hand-pointer fa-2x text-warning"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Chart -->
          <div class="row">
            <div class="col-lg-12">
              <div class="card shadow mb-4">
                <div class="card-header">
                  <h6 class="m-0 font-weight-bold text-primary">30-Day Trends</h6>
                </div>
                <div class="card-body">
                  <div id="fb_chart" style="height: 250px;"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Posts -->
          <div class="row" id="posts_container">
            <!-- Injected via JS -->
          </div>

          <!-- Modal Logout -->
          <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Ohh No!</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <p>Are you sure you want to logout?</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancel</button>
                  <a href="logout.php" class="btn btn-primary">Logout</a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
  <script src="../morris/morris.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="../js/ruang-admin.min.js"></script>
  <script>
    function numberWithCommas(x){ return x!=null ? x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") : '--'; }

    function fetchJSON(url){ return $.getJSON(url).catch(function(err){ console.error(err); return null; }); }

    async function loadSummary(){
      const data = await fetchJSON('fb_api.php?type=summary');
      if (!data) return;
      $('#kpi_likes').text(numberWithCommas(data.fan_count ?? data.fans));
      $('#kpi_followers').text(numberWithCommas(data.followers_count ?? data.fan_count));
    }

    async function loadInsights(){
      const data = await fetchJSON('fb_api.php?type=insights');
      if (!data || !data.series) return;
      const series = data.series;
      const totalImpr = series.reduce((s,v)=>s + (v.impressions||0), 0);
      const totalEng = series.reduce((s,v)=>s + (v.engaged_users||0), 0);
      $('#kpi_impressions').text(numberWithCommas(totalImpr));
      $('#kpi_engaged').text(numberWithCommas(totalEng));
      Morris.Area({
        element: 'fb_chart',
        data: series,
        xkey: 'date',
        ykeys: ['impressions','engaged_users'],
        labels: ['Impressions','Engaged Users'],
        hideHover: 'auto',
        lineColors: ['#4e73df','#1cc88a'],
        parseTime: false,
        fillOpacity: 0.2
      });
    }

    function renderPostCard(p){
      const message = (p.message||'').replace(/</g,'&lt;');
      const impressions = p.insights?.post_impressions ?? '--';
      const engaged = p.insights?.post_engaged_users ?? '--';
      const url = p.permalink_url || '#';
      const date = (p.created_time||'').substring(0,10);
      return `
      <div class="col-xl-4 col-md-6 mb-4">
        <div class="card h-100 post-card">
          <div class="card-body d-flex flex-column">
            <div class="mb-2 text-truncate-3">${message || '<em>No message</em>'}</div>
            <div class="mt-auto d-flex justify-content-between">
              <span class="badge badge-primary">Impr: ${numberWithCommas(impressions)}</span>
              <span class="badge badge-success">Eng: ${numberWithCommas(engaged)}</span>
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">${date}</small>
            <a class="btn btn-sm btn-outline-primary" href="${url}" target="_blank">View</a>
          </div>
        </div>
      </div>`;
    }

    async function loadPosts(){
      const data = await fetchJSON('fb_api.php?type=posts');
      if (!data || !data.data) return;
      const html = data.data.map(renderPostCard).join('');
      $('#posts_container').html(html);
    }

    $(function(){
      loadSummary();
      loadInsights();
      loadPosts();
    });
  </script>
</body>
</html>
