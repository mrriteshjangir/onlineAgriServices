<?php
include("../config.php");
$thisPage = 'Dashboard';
include("components/verifyUser.php");

$all = 0;

$sql = "SELECT DISTINCT invoiceNO FROM orders";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $all++;
  }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php
  include('includes/head.php');
  include('includes/style.php');
  ?>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <!-- Navbar -->
    <?php include('components/nav.php'); ?>
    <!-- End navbar -->

    <!-- Sidebar -->
    <?php include('components/sidebar.php'); ?>
    <!-- End Sidebar -->

    <!-- Main -->
    <div class="content-wrapper">
      <!-- Header -->
      <?php include('components/header.php'); ?>
      <!-- End Header -->


      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">

          <div class="text-center shadow-lg p-2 mb-3 bg-dark rounded">
            <h3>Welcome, <b><?php echo $admName; ?></b></h3>
          </div>

          <div class="row">

            <div class="col-lg-3 col-6">
              <div class="small-box bg-info">
                <div class="inner">
                  <?php
                  $sql = "SELECT * FROM products";
                  $result = $conn->query($sql);
                  if (!$result) {
                    die();
                  }
                  $total = mysqli_num_rows($result);
                  ?>
                  <h3><?php echo $total; ?></h3>
                  <p>Products</p>
                </div>
                <div class="icon">
                  <i class="ion ion-bag"></i>
                </div>
                <a href="products.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

            <div class="col-lg-3 col-6">
              <div class="small-box bg-success">
                <div class="inner">
                  <?php
                  $sql = "SELECT * FROM user_data";
                  $result = $conn->query($sql);
                  if (!$result) {
                    die();
                  }
                  $total = mysqli_num_rows($result);
                  ?>
                  <h3><?php echo $total; ?></h3>
                  <p>Users</p>
                </div>
                <div class="icon">
                  <i class="fas fa fa-tractor"></i>
                </div>
                <a href="users.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

            <div class="col-lg-3 col-6">
              <div class="small-box bg-warning">
                <div class="inner">
                  <?php
                  $sql = "SELECT * FROM brand";
                  $result = $conn->query($sql);
                  if (!$result) {
                    die();
                  }
                  $total = mysqli_num_rows($result);
                  ?>
                  <h3><?php echo $total; ?></h3>
                  <p>Brands</p>
                </div>
                <div class="icon">
                  <i class="fa fa-bookmark"></i>
                </div>
                <a href="brands.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

            <div class="col-lg-3 col-6">
              <div class="small-box bg-danger">
                <div class="inner">
                  <?php
                  $sql = "SELECT * FROM banner";
                  $result = $conn->query($sql);
                  if (!$result) {
                    die();
                  }
                  $total = mysqli_num_rows($result);
                  ?>
                  <h3><?php echo $total; ?></h3>
                  <p>Banners</p>
                </div>
                <div class="icon">
                  <i class="fa fa-clone"></i>
                </div>
                <a href="banners.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

          </div>

          <div class="text-center shadow-lg p-2 mb-3 bg-dark rounded">
            <h3>Orders Highlights</h3>
          </div>

          <div class="row">

            <div class="col-lg-4 col-6">
              <div class="small-box bg-warning">
                <div class="inner">
                  <?php
                  $sql = "SELECT DISTINCT invoiceNO FROM orders WHERE ordStatus = 'Placed'";
                  $result = $conn->query($sql);
                  if (!$result) {
                    die();
                  }
                  $total = mysqli_num_rows($result);
                  ?>
                  <h3><?php echo $total .' / '.$all; ?></h3>
                  <p>New Orders</p>
                </div>
                <div class="icon">
                  <i class="fa fa-plus"></i>
                </div>
                <a href="newOrders.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

            <div class="col-lg-4 col-6">
              <div class="small-box bg-success">
                <div class="inner">
                  <?php
                  $sql = "SELECT DISTINCT invoiceNO FROM orders WHERE ordStatus = 'Confirmed'";
                  $result = $conn->query($sql);
                  if (!$result) {
                    die();
                  }
                  $total = mysqli_num_rows($result);
                  ?>
                  <h3><?php echo $total.' / '.$all; ?></h3>
                  <p>Confirmed Orders</p>
                </div>
                <div class="icon">
                  <i class="fas fa fa-check"></i>
                </div>
                <a href="confirmedOrders.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

            <div class="col-lg-4 col-6">
              <div class="small-box bg-danger">
                <div class="inner">
                  <?php
                  $sql = "SELECT DISTINCT invoiceNO FROM orders WHERE ordStatus = 'Cancelled'";
                  $result = $conn->query($sql);
                  if (!$result) {
                    die();
                  }
                  $total = mysqli_num_rows($result);
                  ?>
                  <h3><?php echo $total.' / '.$all; ?></h3>
                  <p>Cancelled Orders</p>
                </div>
                <div class="icon">
                  <i class="fa fa-times"></i>
                </div>
                <a href="cancelledOrders.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

          </div>
      </section>
    </div>
    <!-- End Main -->

    <!-- Footer -->
    <?php include('components/footer.php'); ?>
    <!-- End Footer -->
  </div>

  <!-- Main JS Script Files -->
  <?php include('includes/script.php'); ?>

</body>

</html>