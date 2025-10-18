<?php include '../connection.php';



if (isset($_POST['login'])) {


  $users = $_POST['usernames'];
  $passs = $_POST['passwords'];


      $sqls = "SELECT * FROM users WHERE username = '$users'";
      $stmts = $conn->prepare($sqls);
      $stmts->execute();
      $results = $stmts->get_result();
      $rows = $results->fetch_assoc();  

      session_regenerate_id();
      $_SESSION['username'] = @$rows['username'];
      $_SESSION['fullname'] = @$rows['fullname'];

      session_write_close();

      if (empty($users) || empty($passs)) {
  
        echo '<script>alert("Type Username and Password!")</script>';
    
     }else{
        if (@$rows['password'] == $passs || @$rows['position'] == 'Admin') {
       
          header("Location: dashboard.php");
          $_SESSION['response']="Welcome Admin Successfully";
          $_SESSION['type']="success";

      }else{

          $_SESSION['response']="Incorrect Credentials";
    $_SESSION['type']="danger";
      }
     }


}


 ?>


<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" con  <title>Facebook Dashboard - Login</title>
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
      background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-dark-blue) 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .login-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      max-width: 400px;
      width: 100%;
      margin: 20px;
    }
    
    .login-header {
      background: var(--facebook-blue);
      color: white;
      padding: 30px;
      text-align: center;
    }
    
    .facebook-logo {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 10px;
    }
    
    .login-subtitle {
      font-size: 16px;
      opacity: 0.9;
    }
    
    .login-form {
      padding: 40px 30px;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-control {
      border: 2px solid #e4e6ea;
      border-radius: 8px;
      padding: 12px 16px;
      font-size: 16px;
      transition: border-color 0.2s;
    }
    
    .form-control:focus {
      border-color: var(--facebook-blue);
      box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.1);
    }
    
    .btn-facebook {
      background: var(--facebook-blue);
      border: none;
      border-radius: 8px;
      padding: 12px;
      font-size: 16px;
      font-weight: 600;
      color: white;
      width: 100%;
      transition: background-color 0.2s;
    }
    
    .btn-facebook:hover {
      background: var(--facebook-dark-blue);
      color: white;
    }
    
    .btn-facebook:focus {
      box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.25);
    }
    
    .login-footer {
      text-align: center;
      padding: 20px 30px;
      background: var(--facebook-gray);
      color: var(--facebook-dark-gray);
      font-size: 14px;
    }
    
    .alert {
      border-radius: 8px;
      border: none;
      margin-bottom: 20px;
    }
    
    .alert-success {
      background: #d4edda;
      color: #155724;
    }
    
    .alert-danger {
      background: #f8d7da;
      color: #721c24;
    }
  </style>stylesheet">
  <body>
  <div class="login-container">
    <div class="login-header">
      <div class="facebook-logo">facebook</div>
      <div class="login-subtitle">Social Media Dashboard</div>
    </div>
    
    <div class="login-form">
      <?php if(isset($_SESSION['response'])){ ?>
      <div class="alert alert-<?= $_SESSION['type']; ?> alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= $_SESSION['response']; ?>
      </div>
      <?php  unset($_SESSION['response']); 
      } ?>

      <form action="" method="post">
        <div class="form-group">
          <input type="text" class="form-control" placeholder="Username" name="usernames" required>
        </div>
        <div class="form-group">
          <input type="password" name="passwords" class="form-control" placeholder="Password" required>
        </div>
        <div class="form-group">
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="rememberMe">
            <label class="custom-control-label" for="rememberMe">Remember me</label>
          </div>
        </div>
        <div class="form-group">
          <button type="submit" class="btn btn-facebook" name="login">
            <i class="fas fa-sign-in-alt mr-2"></i>Login to Dashboard
          </button>
        </div>
      </form>
    </div>
    
    <div class="login-footer">
      <p class="mb-0">Welcome to your Facebook Dashboard</p>
      <small>Manage your social media presence with ease</small>
    </div>
  </div>      </div>
              </div>
            </div>
        <script src="../js/jquery-1.11.2.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="../js/ruang-admin.min.js"></script>
  <script src="../js/plugins.min.js"></script>
  
  <script>
    $(document).ready(function() {
      // Add loading animation to login button
      $('button[name="login"]').click(function() {
        const $btn = $(this);
        const originalText = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Logging in...');
        $btn.prop('disabled', true);
        
        // Re-enable button after 3 seconds (in case of errors)
        setTimeout(function() {
          $btn.html(originalText);
          $btn.prop('disabled', false);
        }, 3000);
      });
      
      // Add focus effects
      $('.form-control').focus(function() {
        $(this).parent().addClass('focused');
      }).blur(function() {
        if ($(this).val() === '') {
          $(this).parent().removeClass('focused');
        }
      });
    });
  </script>
</body>
</html>
@keyframes rotate {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
</style>