<?php
include("../config.php");
$thisPage = 'Login';

if (isset($_COOKIE['admInfo']) || isset($_SESSION['admInfo'])) {
  $_SESSION['note_type'] = 'warning';
  $_SESSION['note_text'] = '<b>Note : </b> You are already logged in.';

  header("Location: index.php");
  exit();
}
if (isset($_POST['submit'])) {
  $email = $_POST['email'];

  $sql = "SELECT * FROM admin_data WHERE admEmail='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      if ($row['admPass'] == md5($_POST['password'])) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = 'Welcome back <b>' . $row['admName'] . '</b>';

        $_SESSION['admInfo'] = $row;

        if (!empty($_POST['remember'])) {
          setcookie('admInfo', $row['admId'], time() + (86400 * 30));
        }

        echo "<script> window.location='index.php'; </script>";
      } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Password is wrong';
      }
    }
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = $email . ' is not registerd with us';
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <?php
  include('includes/head.php');
  include('includes/style.php');

  ?>
  <style>
    .d-not{
      display: none;
    }
    #btn1,#btn2 {
      cursor: pointer;
    }

    #btn1:hover,#btn2:hover {
      color: blue;
    }

    #txt {
      color: orangered;
    }
  </style>

</head>

<body class="hold-transition login-page">

  <div class="login-box">
    <div class="login-logo">
      <a href="admin/"><b><?php echo $projectName; ?></b></a>
    </div>

    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Sign in to admin panel</p>

        <form action="" method="post">
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" name="email">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-1">
            <input type="password" class="form-control" placeholder="Password" name="password" id='pas'>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col">
              <p class="text-left" id='txt'></p>
            </div>
            <div class="col">
              <p class="text-right" id='btn1'>Show Password</p>
              <p class="text-right d-not" id='btn2'>Hide Password</p>
            </div>
          </div>
          <div class="row">
            <div class="col-8">
              <div class="icheck-primary">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">
                  Remember Me
                </label>
              </div>
            </div>
            <div class="col-4">
              <button type="submit" class="btn btn-primary btn-block" name="submit">Sign In</button>
            </div>
          </div>
        </form>
        <p class="mb-1">
          <a href="forgetPassword.php">I forgot my password</a>
        </p>
      </div>
    </div>
  </div>

  <!-- Main JS Script Files -->
  <?php include('includes/script.php'); ?>
  <script>
    var btn1 = document.getElementById('btn1');
    var btn2 = document.getElementById('btn2');
    var txt = document.getElementById('txt');
    var pas = document.getElementById('pas');

    btn1.addEventListener("click", function() {
      if(pas.value != ''){
        txt.innerHTML = pas.value;
        btn1.style.display = 'none';
        btn2.style.display = 'block';
      }
    });

    btn2.addEventListener("click", function() {
      if(pas.value != ''){
        txt.innerHTML = '';
        btn1.style.display = 'block';
        btn2.style.display = 'none';
      }
    });

    pas.addEventListener("keyup", function() {
      if(btn1.style.display == 'none'){
        txt.innerHTML = pas.value;
      }
    });
  </script>
</body>

</html>