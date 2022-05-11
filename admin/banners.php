<?php
include("../config.php");
$thisPage = 'Banner';
include("components/verifyUser.php");

$dir = 'uploads/img/banners/';
$fileInit = 'BNR-';

if (isset($_POST['submitBnr'])) {

    $bnrBigH = mysqli_real_escape_string($conn, $_POST['bnrBigH']);
    $bnrSmlH = mysqli_real_escape_string($conn, $_POST['bnrSmlH']);

    include('./includes/singleImgUpload.php');

    if ($bnrBigH != ' ' && $bnrSmlH != ' ') {
        if (move_uploaded_file($_FILES['myFile']['tmp_name'], $path)) {
            $sql = "INSERT INTO banner(bnrBigH,bnrSmlH,bnrImgUrl,createdAt)VALUES('$bnrBigH','$bnrSmlH','$path',now())";
            if ($conn->query($sql) === TRUE) {

                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'New banner has been added successfully.';

                header('Location: banners.php');
                die();
            }
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Note : Headings are mandatory.';
    }
}



if (isset($_POST['updateBnr'])) {

    $bnrBigH = mysqli_real_escape_string($conn, $_POST['bnrBigH']);
    $bnrSmlH = mysqli_real_escape_string($conn, $_POST['bnrSmlH']);

    include('./includes/singleImgUpload.php');

    if ($bnrBigH != ' ' && $bnrSmlH != ' ') {
        if (empty($_FILES['myFile']['name'])) {
            $sql = "UPDATE banner SET bnrBigH='$bnrBigH',bnrSmlH='$bnrSmlH',updatedAt=now() WHERE bnrId=" . $_GET['bnrId'] . "";
        } else {
            unlink($_GET['bnrImg']);

            move_uploaded_file($_FILES['myFile']['tmp_name'], $path);
            $sql = "UPDATE banner SET bnrBigH='$bnrBigH',bnrSmlH='$bnrSmlH',bnrImgUrl='$path',updatedAt=now() WHERE bnrId=" . $_GET['bnrId'] . "";
        }

        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Banner has been updated successfully.';

            header('Location: banners.php');
            die();
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Note : Headings are mandatory.';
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
    <style>
        #hideBanner {
            display: none;
        }
    </style>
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
                    <button class="btn btn-success mb-2" type="button" data-toggle="modal" data-target="#add-bnr">
                        <i class="nav-icon fas fa-plus mr-1"></i> New Banner
                    </button>
                    <div class="modal fade" id="add-bnr">
                        <div class="modal-dialog">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add New Banner</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" class="form-control" placeholder="Enter Big Heading" name="bnrBigH" required>
                                        <input type="text" class="form-control mt-3" placeholder="Enter Small Heading" name="bnrSmlH" required>
                                        <div class="custom-file mt-3">
                                            <input accept="image/*" type="file" class="custom-file-input" id="bnrImg" name="myFile" required>
                                            <label class="custom-file-label" for="bnrImg">Choose Banner Image</label>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-between">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="submitBnr">Save</button>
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
                                        <th>Banner</th>
                                        <th>Big Heading</th>
                                        <th>Small Heading</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    $fetch = "SELECT * FROM banner ORDER BY bnrId DESC";
                                    $result = $conn->query($fetch);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <th><?php echo $sr; ?></th>

                                                <td>
                                                    <img class="rounded" style="height:10vh" src="<?php echo $row['bnrImgUrl']; ?>" alt="<?php echo $row['bnrBigH']; ?>" />
                                                </td>
                                                <td>
                                                    <h4><?php echo $row['bnrBigH']; ?></h4>
                                                </td>
                                                <td><?php echo $row['bnrSmlH']; ?></td>
                                                <td>
                                                    <button onclick='alertEditBnr(<?php echo $row["bnrId"]; ?>,<?php echo json_encode($row["bnrImgUrl"]); ?>)' class="btn btn-primary btn-sm">
                                                        <i class="fa fa-edit" aria-hidden="true"></i>
                                                    </button>
                                                    <button onclick='alertDeleteBnr(<?php echo $row["bnrId"]; ?>,<?php echo json_encode($row["bnrImgUrl"]); ?>)' class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                    <?php
                                            $sr++;
                                        }
                                    } else {
                                        echo '<tr>
                        <td class="text-center text-danger" colspan="5"> No Banner Found</td>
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

    <div class="modal fade" id="update-bnr">
        <div class="modal-dialog">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Update Banner</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php
                        $id = $_GET['bnrId'];
                        $fetch = "SELECT * FROM banner WHERE bnrId=$id";
                        $result = $conn->query($fetch);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {

                                echo '  <div class="form-group">
                                            <input type="text" class="form-control" value="' . $row['bnrBigH'] . '" placeholder="Enter Big Heading" name="bnrBigH" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="' . $row['bnrSmlH'] . '" placeholder="Enter Small Heading" name="bnrSmlH" required>
                                        </div>
                              
                                        <div class="custom-control custom-checkbox mt-3">
                                            <input class="custom-control-input" type="checkbox" id="allow">
                                            <label for="allow" class="custom-control-label">Edit Banner Image ?</label>
                                        </div>
                              
                                        <div class="custom-file mt-3" id="hideBanner">
                                            <input accept="image/*" type="file" class="custom-file-input" id="brdLogo2" name="myFile">
                                            <label class="custom-file-label" for="brdLogo2">Choose Banner Image</label>
                                        </div>';
                            }
                        }
                        ?>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <a href="banners.php" class="text-decoration-none"><button type="button" class="btn btn-default"> Close</button></a>
                        <button type="submit" class="btn btn-primary" name="updateBnr">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- brdegory Update code ended -->


    <!-- Main JS Script Files -->
    <?php include('includes/script.php'); ?>
    <script>
        function alertEditBnr(q, f) {
            Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to edit this Banner ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, edit it!'
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "banners.php?bnrId=" + q + "&bnrImg=" + f;
                    }
                })
        }

        function alertDeleteBnr(q, f) {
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
                        window.location.href = "pages/deleteBanner.php?q=" + q + "&f=" + f;
                    }
                })
        }

        var imgF = document.getElementById('allow');
        imgF.addEventListener("click", function() {
            if (imgF.checked == true) {
                document.getElementById('hideBanner').style.display = "block";
            } else {
                document.getElementById('hideBanner').style.display = "none";
            }
        });
    </script>

    <?php
    if (isset($_GET['bnrId'])) {
        echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#update-bnr").modal("show");
              });
            </script>';
    }

    ?>
</body>

</html>