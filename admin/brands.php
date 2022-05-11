<?php
include("../config.php");
$thisPage = 'Brands';
include("components/verifyUser.php");
$dir = 'uploads/img/brands/';
$fileInit = 'BRD-';

if (isset($_POST['submitbrd'])) {

    $brdName = mysqli_real_escape_string($conn, $_POST['brdName']);

    include('./includes/singleImgUpload.php');

    if ($brdName != ' ') {
        if (move_uploaded_file($_FILES['myFile']['tmp_name'], $path)) {
            $sql = "INSERT INTO brand(brdName, brdLogoUrl, createdAt)VALUES('$brdName','$path',now())";
            if ($conn->query($sql) === TRUE) {

                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'New Brand <b>' . $brdName . '</b> has added successfully.';

                header('Location: Brands.php');
                die();
            }
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Note : Brand Name cannot be empty.';
    }
}



if (isset($_POST['updatebrd'])) {
    $brdName = mysqli_real_escape_string($conn, $_POST['brdName']);

    include('./includes/singleImgUpload.php');

    if ($brdName != ' ') {
        if (empty($_FILES['myFile']['name'])) {
            $sql = "UPDATE brand SET brdName='$brdName',updatedAt=now() WHERE brdId=" . $_GET['brdId'] . "";
        } else {
            unlink($_GET['brdLogo']);
            move_uploaded_file($_FILES['myFile']['tmp_name'], $path);
            $sql = "UPDATE brand SET brdName='$brdName',brdLogoUrl='$path',updatedAt=now() WHERE brdId=" . $_GET['brdId'] . "";
        }

        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Brand <b>' . $brdName . '</b> has been updated successfully.';

            header('Location: brands.php');
            die();
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Note : Brand Name cannot be empty.';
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
                    <!-- Add brdegory Code started -->
                    <button class="btn btn-success mb-2" type="button" data-toggle="modal" data-target="#add-brd">
                        <i class="nav-icon fas fa-plus mr-1"></i> New Brand
                    </button>
                    <div class="modal fade" id="add-brd">
                        <div class="modal-dialog">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add New Brand</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" class="form-control" placeholder="Enter brand name" name="brdName" required>
                                        <div class="custom-file mt-3">
                                            <input accept="image/*" type="file" class="custom-file-input" id="logoBrd" name="myFile" required>
                                            <label class="custom-file-label" for="logoBrd">Choose Brand Logo</label>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-between">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="submitbrd">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Add brdegory Code Ended -->


                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="myTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Brand Name</th>
                                        <th>Logo</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    $fetch = "SELECT * FROM brand ORDER BY brdName";
                                    $result = $conn->query($fetch);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <th><?php echo $sr; ?></th>
                                                <td><?php echo $row['brdName']; ?></td>
                                                <td>
                                                    <img class="rounded" style="height:6vh" src="<?php echo $row['brdLogoUrl']; ?>" alt="<?php echo $row['brdName']; ?>" />
                                                </td>
                                                <td>
                                                    <button onclick='alertEditBrd(<?php echo $row["brdId"]; ?>,<?php echo json_encode($row["brdLogoUrl"]); ?>)' class="btn btn-primary btn-sm">
                                                        <i class="fa fa-edit" aria-hidden="true"></i>
                                                    </button>
                                                    <button onclick='alertDeleteBrd(<?php echo $row["brdId"]; ?>,<?php echo json_encode($row["brdLogoUrl"]); ?>)' class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                    <?php
                                            $sr++;
                                        }
                                    } else {
                                        echo '<tr>
                        <td class="text-center text-danger" colspan="4"> No Brand Found</td>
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
    <!-- Edit brdegory Model Box -->

    <div class="modal fade" id="update-brd">
        <div class="modal-dialog">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Update Brand</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php
                        $id = $_GET['brdId'];
                        $fetch = "SELECT * FROM brand WHERE brdId=$id";
                        $result = $conn->query($fetch);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<input type="text" class="form-control" value="' . $row['brdName'] . '" 
                              placeholder="Enter brand name" name="brdName" required>
                              <div class="custom-file mt-3">
                                            <input accept="image/*" type="file" class="custom-file-input" id="brdLogo2" name="myFile">
                                            <label class="custom-file-label" for="brdLogo2">Choose Brand Logo</label>
                                        </div>';
                            }
                        }
                        ?>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <a href="brands.php" class="text-decoration-none"><button type="button" class="btn btn-default"> Close</button></a>
                        <button type="submit" class="btn btn-primary" name="updatebrd">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- brdegory Update code ended -->


    <!-- Main JS Script Files -->
    <?php include('includes/script.php'); ?>
    <script>
        function alertEditBrd(q, f) {
            Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to edit this brand ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, edit it!'
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "brands.php?brdId=" + q + "&brdLogo=" + f;
                    }
                })
        }

        function alertDeleteBrd(q, f) {
            Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this brand ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "pages/deleteBrand.php?q=" + q + "&f=" + f;
                    }
                })
        }
    </script>

    <?php
    if (isset($_GET['brdId'])) {
        echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#update-brd").modal("show");
              });
            </script>';
    }

    ?>
</body>

</html>