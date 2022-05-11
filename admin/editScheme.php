<?php
include("../config.php");

$thisPage = 'Edit Scheme';

$schNo = $_GET['q'];

include("components/verifyUser.php");

$dir = 'uploads/img/schemes/';
$fileInit = 'SCH-';

$canDo = 0;

if (isset($_POST['update'])) {

    $schTitle = mysqli_real_escape_string($conn, $_POST['schTitle']);
    $schDetails = mysqli_real_escape_string($conn, $_POST['schDetails']);

    include('./includes/singleImgUpload.php');

    if (empty($_FILES['myFile']['name'])) {
        $sql = "UPDATE schemes SET schTitle='$schTitle', schDetails='$schDetails', updatedAt=now() WHERE schNo = '$schNo'";
        $canDo = 1;
    } else if ($status != 0) {
        if (move_uploaded_file($_FILES['myFile']['tmp_name'], $path)) {
            unlink($_GET['f']);

            $sql = "UPDATE schemes SET schTitle='$schTitle', schImage='$path', schDetails='$schDetails', updatedAt=now() WHERE schNo = '$schNo'";
            $canDo = 1;
        }
    }
    if ($canDo == 1) {
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'New <b> Scheme </b> has updated successfully.';

            header('Location: schemes.php');
            exit();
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
                    <a class="btn btn-primary text-decoration-none mb-2" href="products.php">
                        <i class="nav-icon far fa-list-alt"></i> Product List
                    </a>
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <?php
                                $fetch = "SELECT * FROM schemes ORDER BY createdAt DESC";
                                $result = $conn->query($fetch);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <p class="text-danger">Current Banner</p>
                                                <img class="rounded" style="height:20vh" src="<?php echo $row['schImage']; ?>" alt="<?php echo $row['schTitle']; ?>" />
                                            </div>
                                            <div class="col-md-9">
                                                <div class="form-group">
                                                    <label>Scheme Title <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" value="<?php echo $row['schTitle']; ?>" placeholder="Enter Scheme Title" name='schTitle' required>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="schImage">Select Banner Image</label>
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input accept="image" type="file" class="custom-file-input" id="schImage" name="myFile">
                                                            <label class="custom-file-label" for="proImages">Choose Banner Image</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="text-danger">If you don't want toupdate banner, skip it.</span>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Description <sup><b class="text-danger">*</b></sup></label>
                                                    <textarea class="form-control summernote" id="textschDetails" rows="5" placeholder="Enter Scheme Details" name="schDetails"><?php echo $row['schDetails']; ?></textarea>
                                                </div>
                                            </div>

                                        </div>
                                        <button type="submit" class="btn btn-success mr-3" name="update">Update Schemes</button>
                                        <button type="reset" class="btn btn-warning">Reset</button>
                                <?php
                                    }
                                }
                                ?>
                            </form>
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