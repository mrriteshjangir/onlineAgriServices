<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <!-- <a href="index3.html" class="brand-link">
    <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    
  </a> -->

  <!-- Sidebar -->
  <div class="sidebar">

    <?php
    if (isset($_COOKIE['admInfo'])) {
      $id = $_COOKIE['admInfo'];

      $sql = "SELECT * FROM admin_data WHERE admId=$id";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $admLogo = $row['admProfile'];
          $_SESSION['admProfile'] = $row['admProfile'];
          $admName = $row['admName'];
        }
      }
    } else {
      $admLogo = $_SESSION['admInfo']['admProfile'];
      $_SESSION['admProfile'] = $_SESSION['admInfo']['admProfile'];
      $admName = $_SESSION['admInfo']['admName'];
    }

    ?>
    <!-- Sidebar user panel (optional) -->

    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?php echo $admLogo; ?>" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block"><b><?php echo $admName; ?></b></a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item">
          <a href="index.php" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-header pt-2">MANAGE STORE</li>

        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-chart-pie"></i>
            <p>
              Manage Products
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="banners.php" class="nav-link">
                <i class="far fa-list-alt nav-icon"></i>
                <p>Banners</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="categories.php" class="nav-link">
                <i class="far fa-list-alt nav-icon"></i>
                <p>Categories</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="brands.php" class="nav-link">
                <i class="far fa-list-alt nav-icon"></i>
                <p>Brands</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="products.php" class="nav-link">
                <i class="far fa-list-alt nav-icon"></i>
                <p>Products</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-shopping-cart"></i>
            <p>Manage Orders
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="newOrders.php" class="nav-link">
                <i class="far fa-list-alt nav-icon"></i>
                <p>New Orders</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="confirmedOrders.php" class="nav-link">
                <i class="far fa-list-alt nav-icon"></i>
                <p>Confirmed</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="cancelledOrders.php" class="nav-link">
                <i class="far fa-list-alt nav-icon"></i>
                <p>Cancelled</p>
              </a>
            </li>

          </ul>
        </li>

        <li class="nav-item">
          <a href="history.php" class="nav-link">
            <i class="nav-icon fas fa-file-invoice"></i>
            <p>Invoice History</p>
          </a>
        </li>

        <li class="nav-header pt-2">MANAGE ACCOUNTS</li>

        <li class="nav-item">
          <a href="users.php" class="nav-link">
            <i class="nav-icon fas fa-tractor"></i>
            <p>Users</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="treaders.php" class="nav-link">
            <i class="nav-icon fas fa-store"></i>
            <p>Treaders</p>
          </a>
        </li>

        <li class="nav-header pt-2">MANAGE INFORMATION</li>

        <li class="nav-item">
          <a href="schemes.php" class="nav-link">
            <i class="nav-icon fa fa-tasks"></i>
            <p>Govt. Schemes</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="soilTest.php" class="nav-link">
            <i class="nav-icon fa fa-hourglass-start"></i>
            <p>Soil Test</p>
          </a>
        </li>

        <li class="nav-header pt-2">MANAGE ADMIN</li>

        <li class="nav-item">
          <a href="profileSetting.php" class="nav-link">
            <i class="nav-icon fa fa-cogs"></i>
            <p>Setting</p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>