<?php
include("../config.php");
$thisPage = 'Category';
include("components/verifyUser.php");

if (isset($_POST['submitCat'])) {
  $catTitle = $_POST['catTitle'];

  if (!empty($catTitle)) {
    $sql = "INSERT INTO category(catTitle,createdAt)VALUES('$catTitle',now())";
    if ($conn->query($sql) === TRUE) {
      $_SESSION['note_type'] = 'success';
      $_SESSION['note_text'] = 'Category <b>' . $catTitle . '</b> added successfully.';
    } else {
      $_SESSION['note_type'] = 'error';
      $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
    }
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'Please select category title properly.';
  }
}


if (isset($_POST['updateCat'])) {
  $catTitle = $_POST['catTitle'];

  if (!empty($catTitle)) {
    $sql = "UPDATE category SET catTitle='$catTitle',updatedAt=now() WHERE catId=" . $_GET['catId'] . "";
    if ($conn->query($sql) === TRUE) {
      $_SESSION['note_type'] = 'success';
      $_SESSION['note_text'] = 'Category <b>' . $catTitle . '</b> has benn updated successfully.';

      header('Location:categories.php');
    } else {
      $_SESSION['note_type'] = 'error';
      $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
    }
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'Please select category title properly.';
  }
}


if (isset($_POST['submitSub'])) {
  $scatTitle = $_POST['scatTitle'];
  $catId = $_POST['catId'];

  if ($_POST['catId'] != 'null' && !empty($_POST['catId'])) {
    $sql = "INSERT INTO subcategory(scatTitle,catId,createdAt)VALUES('$scatTitle',$catId,now())";
    if ($conn->query($sql) === TRUE) {
      $_SESSION['note_type'] = 'success';
      $_SESSION['note_text'] = 'Sub Category <b>' . $scatTitle . '</b> added successfully.';
    } else {
      $_SESSION['note_type'] = 'error';
      $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
    }
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'Please select category title properly.';
  }
}

if (isset($_POST['updateSub'])) {
  $scatTitle = $_POST['scatTitle'];

  if (!empty($scatTitle)) {
    $sql = "UPDATE subcategory SET scatTitle='$scatTitle',updatedAt=now() WHERE scatId=" . $_GET['scatId'] . "";
    if ($conn->query($sql) === TRUE) {
      $_SESSION['note_type'] = 'success';
      $_SESSION['note_text'] = 'Sub Category <b>' . $scatTitle . '</b> has benn updated successfully.';

      header('Location:categories.php');
    } else {
      $_SESSION['note_type'] = 'error';
      $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
    }
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'Please select category title properly.';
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
          <!-- Add Category Code started -->
          <button class="btn btn-success mb-2" type="button" data-toggle="modal" data-target="#add-cat">
            <i class="nav-icon fas fa-plus mr-1"></i> New Category
          </button>
          <div class="modal fade" id="add-cat">
            <div class="modal-dialog">
              <form action="" method="POST">
                <div class="modal-content">
                  <div class="modal-header">
                    <h4 class="modal-title">Add New Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <input type="text" class="form-control" placeholder="Enter Category Title" name="catTitle">
                  </div>
                  <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="submitCat">Save</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <!-- Add Category Code Ended -->


          <!-- Add Sub Category Code started -->
          <button class="btn btn-primary mb-2" type="button" data-toggle="modal" data-target="#add-scat">
            <i class="nav-icon fas fa-plus mr-1"></i> New Sub Category
          </button>
          <div class="modal fade" id="add-scat">
            <div class="modal-dialog">
              <form action="" method="POST">
                <div class="modal-content">
                  <div class="modal-header">
                    <h4 class="modal-title">Add Sub Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <div class="form-group">
                      <select class="form-control" name="catId">
                        <option value="null">-: Select Category :-</option>
                        <?php
                        $fetchC = "SELECT * FROM category";
                        $resultC = $conn->query($fetchC);
                        if ($resultC->num_rows > 0) {
                          while ($rowc = $resultC->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $rowc['catId'] ?>"><?php echo $rowc['catTitle'] ?></option>
                        <?php
                          }
                        } else {
                          echo '<option value="null">No Category Found</option>';
                        }
                        ?>
                      </select>
                    </div>
                    <input type="text" class="form-control" placeholder="Enter Sub Category Title" name="scatTitle">
                  </div>
                  <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="submitSub">Save</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <!-- Add Sub Category Code Ended -->

          <div class="card">
            <!-- /.card-header -->
            <div class="card-body">
              <table id="myTable" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Category Title</th>
                    <th>Sub Categories</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sr = 1;
                  $fetch = "SELECT * FROM category";
                  $result = $conn->query($fetch);
                  if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                  ?>
                      <tr>
                        <th><?php echo $sr; ?></th>
                        <td><?php echo $row['catTitle']; ?></td>
                        <td>

                          <div class="card-footer p-0 rounded">
                            <ul class="nav flex-column">
                              <?php
                              $ssr = 1;
                              $sfetch = "SELECT * FROM subcategory WHERE catId=" . $row['catId'] . " ORDER BY scatTitle ASC";
                              $sresult = $conn->query($sfetch);
                              if ($sresult->num_rows > 0) {
                                while ($srow = $sresult->fetch_assoc()) {
                              ?>
                                  <li class="nav-item">
                                    <p class="nav-link text-primary m-0 d-flex align-items-center justify-content-between">
                                      <?php echo $ssr . " : "; ?><?php echo $srow['scatTitle']; ?>
                                      <span>
                                        <i onclick="alertEditSub(<?php echo $srow['scatId']; ?>)" style="cursor:pointer" class="text-primary fa fa-edit mr-2" aria-hidden="true"></i>

                                        <i onclick="alertDeleteSub(<?php echo $srow['scatId']; ?>)" style="cursor:pointer" class="text-danger fa fa-trash" aria-hidden="true"></i>
                                      </span>
                                    </p>
                                  </li>
                              <?php
                                  $ssr++;
                                }
                              } else {
                                echo '<li class="nav-item text-danger p-2">
                                  No sub category added
                              </li>';
                              }
                              ?>
                            </ul>

                          </div>
                        </td>
                        <td>
                          <button onclick="alertEditCat(<?php echo $row['catId']; ?>)" class="btn btn-primary btn-sm">
                            <i class="fa fa-edit" aria-hidden="true"></i>
                          </button>
                          <button onclick="alertDeleteCat(<?php echo $row['catId']; ?>)" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash" aria-hidden="true"></i>
                          </button>
                        </td>
                      </tr>
                  <?php
                      $sr++;
                    }
                  } else {
                    echo '<tr>
                        <td class="text-center text-danger" colspan="4"> No Category Found</td>
                        </tr>';
                  }
                  ?>
                </tbody>
              </table>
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
  <!-- Edit Category Model Box -->

  <div class="modal fade" id="update-cat">
    <div class="modal-dialog">
      <form action="" method="POST">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Update Category</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <?php
            $id = $_GET['catId'];
            $fetch = "SELECT * FROM category WHERE catId=$id";
            $result = $conn->query($fetch);
            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo '<input type="text" class="form-control" value="' . $row['catTitle'] . '" 
                  placeholder="Enter Category Title" name="catTitle">';
              }
            }
            ?>
          </div>
          <div class="modal-footer justify-content-between">
            <a href="categories.php" class="text-decoration-none"><button type="button" class="btn btn-default"> Close</button></a>
            <button type="submit" class="btn btn-primary" name="updateCat">Update</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <!-- Category Update code ended -->

  <!-- Edi sub category -->
  <div class="modal fade" id="update-sub">
    <div class="modal-dialog">
      <form action="" method="POST">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Update Sub Category</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <?php
            $id = $_GET['scatId'];
            $fetch = "SELECT * FROM subcategory WHERE scatId=$id";
            $result = $conn->query($fetch);
            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo '<input type="text" class="form-control" value="' . $row['scatTitle'] . '" 
                  placeholder="Enter Sub Category Title" name="scatTitle">';
              }
            }
            ?>
          </div>
          <div class="modal-footer justify-content-between">
            <a href="categories.php" class="text-decoration-none"><button type="button" class="btn btn-default"> Close</button></a>
            <button type="submit" class="btn btn-primary" name="updateSub">Update</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <!-- Main JS Script Files -->
  <?php include('includes/script.php'); ?>
  <script>
    function alertEditCat(q) {
      Swal.fire({
          title: 'Are you sure?',
          text: "You want to edit this category ?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, edit it!'
        })
        .then((result) => {
          if (result.isConfirmed) {
            window.location.href = "categories.php?catId=" + q;
          }
        })
    }

    function alertDeleteCat(q) {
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
            window.location.href = "pages/deleteCategory.php?q=" + q;
          }
        })
    }

    function alertEditSub(q) {
      Swal.fire({
          title: 'Are you sure?',
          text: "You want to edit this sub category ?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, edit it!'
        })
        .then((result) => {
          if (result.isConfirmed) {
            window.location.href = "categories.php?scatId=" + q;
          }
        })
    }

    function alertDeleteSub(q) {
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
            window.location.href = "pages/deleteSubCategory.php?q=" + q;
          }
        })
    }
  </script>

  <?php
  if (isset($_GET['catId'])) {
    echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#update-cat").modal("show");
              });
            </script>';
  }

  if (isset($_GET['scatId'])) {
    echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#update-sub").modal("show");
              });
            </script>';
  }
  ?>
</body>

</html>