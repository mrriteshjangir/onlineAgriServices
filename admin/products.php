<?php
include("../config.php");
$thisPage = 'Product';
include("components/verifyUser.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php
  include('includes/head.php');
  include('includes/style.php');
  ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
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
          <a class="btn btn-primary text-decoration-none mb-2" href="addProduct.php">
            <i class="nav-icon fas fa-plus"></i> New Product
          </a>
          <div class="card">
            <div class="card-body">
              <table id="myTable" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Brand</th>
                    <th>Deatils</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sr = 1;

                  $fetch=" SELECT * FROM products as p 
                  INNER JOIN category as c ON p.catId = c.catId 
                  INNER JOIN subcategory as s ON p.scatId = s.scatId 
                  LEFT JOIN brand as b ON p.brdId = b.brdId
                  ORDER BY p.proId DESC";

                  $result = $conn->query($fetch);
                  if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                  ?>
                      <tr>
                        <th><?php echo $sr; ?></th>
                        <td><?php echo $row['proTitle']; ?></td>
                        <td>
                          <s class="text-danger mr-1">₹ <?php echo $row['proMrp']; ?></s>
                          <b class="text-success">₹ <?php echo $row['proPrice']; ?></b>
                        </td>
                        <td><?php echo $row['proQty']; ?></td>
                        <td><?php echo $row['brdName']; ?></td>
                        <td>
                          <button class="btn btn-info mb-2 btn-sm" type="button" data-toggle="modal" data-target="#more<?php echo $row['proId'] ?>">
                            <i class="nav-icon fas fa-eye mr-1"></i> More
                          </button>
                          <div class="modal fade" id="more<?php echo $row['proId'] ?>">
                            <div class="modal-dialog modal-lg">
                              <form action="" method="POST">
                                <div class="modal-content">
                                  <div class="modal-body">
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Images</div>
                                        <?php
                                        $sfetch = "SELECT * FROM productimages WHERE proId=" . $row['proId'] . "";
                                        $sresult = $conn->query($sfetch);
                                        if ($sresult->num_rows > 0) {
                                          echo '<div class="d-flex justify-content-around flex-wrap gallery">';
                                          while ($srow = $sresult->fetch_assoc()) {
                                        ?><div>
                                              <img style="border:1px solid black;border-radius:5px;width:100px;margin:2%;padding:5px;" src="<?php echo $srow['proImgUrl']; ?>">
                                              <button type="button" class="btn btn-danger btn-sm float-right" onclick='alertDelProImg(<?php echo $srow["proImgId"]; ?>,<?php echo json_encode($srow["proImgUrl"]); ?>)'>
                                                <i class="fas fa-trash"></i>
                                              </button>
                                            </div>
                                        <?php }
                                          echo '</div><hr>';
                                        }
                                        ?>
                                      </div>
                                      <div class="col-md-12">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Title</div>
                                        <p><?php echo $row['proTitle']; ?></p>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Category</div>
                                        <p><?php echo $row['catTitle']; ?></p>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Sub Category</div>
                                        <p><?php echo $row['scatTitle']; ?></p>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Weight</div>
                                        <p>
                                          <?php
                                          if ($row['proWgtVal'] != 0) {
                                            echo $row['proWgtVal'] . ' ';
                                          }
                                          echo ucwords($row['proWgtUnt']);
                                          ?>
                                        </p>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Pricing</div>
                                        <p>
                                          <s class="text-danger mr-1">₹ <?php echo $row['proMrp']; ?></s>
                                          <b class="text-success">₹ <?php echo $row['proPrice']; ?></b>
                                        </p>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Quantity</div>
                                        <p><?php echo $row['proQty']; ?></p>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Brand</div>
                                        <p><?php echo $row['brdName']; ?></p>
                                      </div>
                                      <?php
                                      if ($row['proUses'] !='0') {
                                        echo '
                                          <div class="col-md-12">
                                            <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Uses</div>
                                            <p class="text-justify">' . $row['proUses'] . '</p>
                                          </div>';
                                      }

                                      if ($row['proDtls'] !='0') {
                                        echo '
                                          <div class="col-md-12">
                                            <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Details</div>
                                            <p class="text-justify">' . $row['proDtls'] . '</p>
                                          </div>';
                                      }

                                      if ($row['proTechSpec'] !='0') {
                                        echo '
                                          <div class="col-md-12">
                                            <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Technical Specification</div>
                                            <p class="text-justify">' . $row['proTechSpec'] . '</p>
                                          </div>';
                                      }
                                      

                                      if($row['proSrvTyp'] != 'not available'){
                                       echo '<div class="col-md-12">
                                        <div class="card-header border-bottom bg-secondary text-danger pt-1 pb-1">Product Services </div>
                                        <p>'.ucwords($row["proSrvTyp"]).''; 
                                        
                                        if ($row['proSrvBy'] !='0') {
                                              echo ' -- ' . $row['proSrvBy'];
                                            }
                                            if ($row['proSrvDtn'] !=0) {
                                              echo ' -- ' . $row['proSrvDtn'];
                                            }
                                        echo'
                                        </p>
                                      </div>';
                                          }
                                      ?>
                                    </div>
                                  </div>
                                  <div class="modal-footer justify-content-between">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>
                              </form>
                            </div>
                          </div>
                        </td>
                        <td>
                          <button onclick="alertEditPro(<?php echo $row['proId']; ?>)" class="btn btn-primary btn-sm">
                            <i class="fa fa-edit" aria-hidden="true"></i>
                          </button>
                          <button onclick="alertDeletePro(<?php echo $row['proId']; ?>)" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash" aria-hidden="true"></i>
                          </button>
                        </td>
                      </tr>
                  <?php
                      $sr++;
                    }
                  } else {
                    echo '<tr>
                        <td class="text-danger text-center bolder" colspan="7"> No Products Found</td>
                        </tr>';
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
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
  <script>
    function alertEditPro(q) {
      Swal.fire({
          title: 'Are you sure?',
          text: "You want to edit this product ?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, edit it!'
        })
        .then((result) => {
          if (result.isConfirmed) {
            window.location.href = "editProduct.php?proId=" + q;
          }
        })
    }

    function alertDeletePro(q) {
      Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        })
        .then((result) => {
          if (result.isConfirmed) {
            window.location.href = "pages/deleteProduct.php?q=" + q;
          }
        })
    }


    function alertDelProImg(q, f) {
      Swal.fire({
          title: 'Are you sure?',
          text: "Do you want to delete this Image ?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        })
        .then((result) => {
          if (result.isConfirmed) {
            window.location.href = "pages/deleteProductImage.php?q=" + q + "&f=" + f;
          }
        })
    }
  </script>

</body>

</html>