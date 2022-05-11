<?php
include("../config.php");
$thisPage = 'Forget Password';

include("components/verifyUser.php");

if (isset($_POST['submit'])) {
  $email = $_POST['email'];

  $check = "SELECT * FROM auth WHERE admEmail='$email'";
  $result = $conn->query($check);
  if ($result->num_rows > 0) {
    $otpSr = chr(rand(65, 90)) . chr(rand(65, 90)) . rand(1111, 9999);
    $otpValue = chr(rand(65, 90)) . rand(11, 99) . chr(rand(65, 90)) . rand(11, 99);

    $selectedTime = date('Y-m-d H:i:s', time());
    $endTime = strtotime("+15 minutes", strtotime($selectedTime));
    $stamp = date('Y-m-d H:i:s', $endTime);

    $sql = "INSERT INTO tokens(otpSr,otpValue,otpFor,expTime)VALUES('$otpSr','$otpValue','$email','$stamp')";
    if ($conn->query($sql) === TRUE) {
      $_SESSION['note_type'] = 'success';
      $_SESSION['note_text'] = 'Password sent on <b>' . $email . '</b>';
    } else {
      $_SESSION['note_type'] = 'error';
      $_SESSION['note_text'] = 'Something went wrong' . $conn->error;
    }
  } else {

    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = $email . ' email is not registerd with us';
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
</head>

<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <a href="admin/"><b><?php echo $projectName; ?></b></a>
    </div>

    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">You forgot your password? Here you can easily retrieve a new password.</p>

        <form action="" method="POST">
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" name="email">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block" name="submit">Request new password</button>
            </div>
            <!-- /.col -->
          </div>
        </form>

        <p class="mt-3 mb-1">
          <a href="login.php">Login</a>
        </p>
        <!-- <p class="mb-0">
        <a href="register.html" class="text-center">Register a new membership</a>
      </p> -->
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
  <!-- /.login-box -->

  <!-- Main JS Script Files -->
  <?php include('includes/script.php'); ?>

</body>

</html>