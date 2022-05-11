<?php
require_once('../config.php');

$thisPage = 'Add Schemes';

include("components/verifyUser.php");

$dir = 'uploads/img/schemes/';
$fileInit = 'SCH-';

if (isset($_POST['submit'])) {

    //create scheme No
    $schNo = chr(rand(66, 89)) . chr(rand(66, 89)) . rand(00, 11) . round(microtime(true));

    $schTitle = mysqli_real_escape_string($conn, $_POST['schTitle']);
    $schDetails = mysqli_real_escape_string($conn, $_POST['schDetails']);

    include('./includes/singleImgUpload.php');

    if ($status!=0) {
        if (move_uploaded_file($_FILES['myFile']['tmp_name'], $path)) {

            $sql = "INSERT INTO schemes(schNo, schTitle, schImage, schDetails, createdAt)VALUES('$schNo', '$schTitle', '$path', '$schDetails',now())";
            if ($conn->query($sql) === TRUE) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'New <b> Scheme </b> has added successfully.';

                header('Location: schemes.php');
                exit();
            }
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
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
                    <a class="btn btn-primary text-decoration-none mb-2" href="schemes.php">
                        <i class="nav-icon far fa-list-alt"></i> Schemes List
                    </a>
                </div>
                <div class="card">
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <label>Scheme Title <sup><b class="text-danger">*</b></sup></label>
                                        <input type="text" class="form-control" placeholder="Enter Scheme Title" name='schTitle' required>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="schImage">Select Banner Image <sup><b class="text-danger">*</b></sup></label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input accept="image" type="file" class="custom-file-input" id="schImage" name="myFile" required>
                                                <label class="custom-file-label" for="proImages">Choose Banner Image</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Description <sup><b class="text-danger">*</b></sup></label>
                                        <textarea class="form-control summernote" id="textschDetails" rows="5" placeholder="Enter Scheme Details" name="schDetails"></textarea>
                                    </div>
                                </div>

                            </div>
                            <button type="submit" class="btn btn-success mr-3" name="submit">Save Schemes</button>
                            <button type="reset" class="btn btn-warning">Reset</button>
                        </form>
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