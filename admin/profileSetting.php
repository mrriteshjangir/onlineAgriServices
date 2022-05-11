<?php
include("../config.php");

$thisPage = 'Profile Settings';

include("components/verifyUser.php");
$dir = 'uploads/img/admin/';
$fileInit = 'ADM-';

if (isset($_POST['updateProfile'])) {

    $admName = mysqli_real_escape_string($conn, $_POST['admName']);
    $admEmail = mysqli_real_escape_string($conn, $_POST['admEmail']);
    $admMobile = mysqli_real_escape_string($conn, $_POST['admMobile']);
    $shope_no = mysqli_real_escape_string($conn, $_POST['shope_no']);
    $street_name = mysqli_real_escape_string($conn, $_POST['street_name']);
    $area_name = mysqli_real_escape_string($conn, $_POST['area_name']);
    $city_name = mysqli_real_escape_string($conn, $_POST['city_name']);
    $pin_code = mysqli_real_escape_string($conn, $_POST['pin_code']);
    $state_name = mysqli_real_escape_string($conn, $_POST['state_name']);

    include('./includes/singleImgUpload.php');

    if (empty($_FILES['myFile']['name'])) {
        $sql = "UPDATE admin_data SET admName='$admName',admEmail='$admEmail',admMobile=$admMobile,shope_no=$shope_no,street_name='$street_name',
        area_name='$area_name',city_name='$city_name',pin_code=$pin_code,state_name='$state_name',updatedAt=now() WHERE admId=1";
    } else {
        unlink($_SESSION['admProfile']);

        move_uploaded_file($_FILES['myFile']['tmp_name'], $path);
        $sql = "UPDATE admin_data SET admName='$admName',admEmail='$admEmail',admProfile='$path',admMobile=$admMobile,shope_no=$shope_no,street_name='$street_name',
        area_name='$area_name',city_name='$city_name',pin_code=$pin_code,state_name='$state_name',updatedAt=now() WHERE admId=1";

        $_SESSION['admInfo']['admProfile'] = $path;
    }

    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = 'Admin Information has been updated successfully.';

    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
    }
}

if (isset($_POST['updatePass'])) {
    $newPass = mysqli_real_escape_string($conn, $_POST['newPass']);
    $confPass = mysqli_real_escape_string($conn, $_POST['confPass']);

    if($newPass == $confPass){
        $encPass = md5($newPass);

        $sql = "UPDATE admin_data SET admPass='$encPass',updatedAt=now() WHERE admId=1";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Admin Password has been updated successfully.';
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
    }else{
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'New password & Confirm password not same.';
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
                    <a class="btn btn-primary text-decoration-none mb-2" href="#" data-toggle="modal" data-target="#update-pass">
                        <i class="nav-icon fa fa-key"></i> Change Password
                    </a>

                    <div class="modal fade" id="update-pass">
                        <div class="modal-dialog">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Update Password</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">

                                       <div class="form-group">
                                            <input type="password" class="form-control" placeholder="New Password" name="newPass" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Confirm Password" name="confPass" required>
                                        </div>

                                    </div>
                                    <div class="modal-footer justify-content-between">
                                        <a href="profileSetting.php" class="text-decoration-none"><button type="button" class="btn btn-default"> Close</button></a>
                                        <button type="submit" class="btn btn-primary" name="updatePass">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <?php
                                $fetch = "SELECT * FROM admin_data WHERE admId=1";
                                $result = $conn->query($fetch);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <div class="row">

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Name <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" value="<?php echo $row['admName']; ?>" name='admName' required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Email <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="email" class="form-control" value="<?php echo $row['admEmail']; ?>" name='admEmail' required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Mobile <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="number" class="form-control" value="<?php echo $row['admMobile']; ?>" name='admMobile' maxlength="10" minlength="10" required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Profile <sup><b class="text-danger">*</b></sup></label>
                                                <div class="custom-file mb-3">
                                                    <input accept="image/*" type="file" class="custom-file-input" id="admProImg" name="myFile">
                                                    <label class="custom-file-label" for="admProImg">Choose Profile Picture</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Shope No. <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="number" class="form-control" value="<?php echo $row['shope_no']; ?>" name='shope_no' required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Street Name <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" value="<?php echo $row['street_name']; ?>" name='street_name' required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Area Name <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" value="<?php echo $row['area_name']; ?>" name='area_name' required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>City Name <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" value="<?php echo $row['city_name']; ?>" name='city_name' required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Pincode <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" value="<?php echo $row['pin_code']; ?>" name='pin_code' required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>State <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" value="<?php echo $row['state_name']; ?>" name='state_name' required>
                                                </div>
                                            </div>

                                        </div>
                                <?php
                                    }
                                }
                                ?>
                                <button type="submit" class="btn btn-success mr-3" name="updateProfile">Update</button>
                                <button type="reset" class="btn btn-warning">Reset</button>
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