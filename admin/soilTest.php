<?php
include("../config.php");

$thisPage = 'Soil Testing';

include("components/verifyUser.php");

$dir = 'uploads/files/soil-test-result/';

$fileInit = 'STR-';

if (isset($_POST['addresult'])) {

    $stNo = $_POST['stNo'];

    $status = -1;

    $rand = 0000;

    $temp = explode(".", $_FILES['myFile']['name']);

    $newFileName = $fileInit . round(microtime(true)) . "-" . $rand++ . "." . end($temp);

    $path = $dir . $newFileName;

    $ext = pathinfo($_FILES['myFile']['name'], PATHINFO_EXTENSION);

    if ($_FILES['myFile']['size'] == NULL) {
        $status = 0;
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = "Brand Logo is mandatory";
    } else if ($ext == 'pdf' || $ext == 'doc' || $ext == 'dox') {
        if (!file_exists($path)) {
            if ($_FILES['myFile']['size'] < !500000) {
                $status = 0;
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = "The limit file is exiced.The allowed size is 500 KB.";
            }
        } else {
            $status = 0;
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = "This file is already uploaded.";
        }
    } else {
        $status = 0;
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = "This " . $ext . " file type is not allowed";
    }

    if ($status != 0) {
        if (move_uploaded_file($_FILES['myFile']['tmp_name'], $path)) {
            $sql = "UPDATE soil_testing SET stResult = '$path',stStatus = 2, updatedAt = now() WHERE stNo = '$stNo'";
            if ($conn->query($sql) === TRUE) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'Test Result has added successfully.';

                header('Location: soilTest.php');
                exit();
            }
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            header('Location: soilTest.php');
            exit();
        }
    }
}

if (isset($_GET['delId'])) {
    $stNo = $_GET['delId'];
    $file = $_GET['f'];

    if (!$file == '') {
        unlink($file);
    }

    $sql = "DELETE FROM soil_testing WHERE stNo = '$stNo'";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = 'Test is deleted successfully.';

        header('Location: soilTest.php');
        exit();
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

        header('Location: soilTest.php');
        exit();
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

                    <div class="card">
                        <h5 class="p-2 m-0 text-center bg-dark">Soil Test Request Table</h5>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="myTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Test Number</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th>Result / Report</th>
                                        <th>Rised At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 0;
                                    $stStatus = '';

                                    // get all soil test
                                    $soilTListSQL = "SELECT * FROM soil_testing as s INNER JOIN adressbook as a ON s.aId = a.aId ";

                                    $soilTList = $conn->query($soilTListSQL);
                                    if ($soilTList->num_rows > 0) {
                                        while ($soilTItem = $soilTList->fetch_assoc()) {

                                            if ($soilTItem['stStatus'] == 0) {
                                                $stStatus = '<b class="text-danger">Pending</b>';
                                            } else if ($soilTItem['stStatus'] == 1) {
                                                $stStatus = '<b class="text-warning">Testing</b>';
                                            } else if ($soilTItem['stStatus'] == 2) {
                                                $stStatus = '<b class="text-success">Completed</b>';
                                            }


                                            // Date Formate
                                            $oD = $soilTItem['createdAt'];
                                            $dt = new DateTime($oD);

                                            $date = $dt->format('d/m/Y');
                                            $time = $dt->format('h:i A');

                                            echo '
                                            <tr>
												<td>' . ++$sr . '</td>
												<td>' . $soilTItem['stNo'] . '</td>
												<td>
													<address>
												 		<b>' . $soilTItem['aName'] . '</b>, <a href="tel:' . $soilTItem['aMobile'] . '" style="text-decoration:none">' . $soilTItem['aMobile'] . '</a>, <br>' . $soilTItem['aColony'] . ' , ' . $soilTItem['aArea'] . ', <br>' . $soilTItem['aCity'] . ' - ' . $soilTItem['aPincode'] . ', ' . $soilTItem['aState'] . ' . <br> <b>Address Type : </b>' . $soilTItem['aType'] . '.<br><b>Landmark : </b>' . $soilTItem['aLandmark'] . '
													</address>
												</td>
												<td>' . $stStatus . '</td>';
                                            if ($soilTItem['stStatus'] == 2) {
                                                echo '
                                                    <td>
                                                    <a class="btn btn-success btn-sm" href="#" data-toggle="modal" data-target="#viewResult' . $soilTItem['stNo'] . '" style="text-decoration: none;	display: block;">
                                                    <span class="fa fa-eye" aria-hidden="true"></span> View Report
                                                </a>
                                                    </td>';
                                            } else if ($soilTItem['stStatus'] == 0) {
                                                echo '
                                                    <td>
                                                    <a class="btn btn-warning btn-sm" href="./components/approveTesting.php?stNo=' . $soilTItem['stNo'] . '" style="text-decoration: none;	display: block;">
                                                    <span class="fa fa-space-shuttle" aria-hidden="true"></span> Mark as Testing
                                                </a>
                                                    </td>';
                                            } else {
                                    ?>
                                                <td>
                                                    <button onclick='alertAddResult(<?php echo json_encode($soilTItem["stNo"]); ?>)' class="btn btn-primary btn-sm w-100">
                                                        <span class="fa fa-upload" aria-hidden="true"></span> Upload
                                                    </button>
                                                </td>
                                            <?php
                                            }
                                            echo '
												<td>
													' . $date, ' | ', $time . '
                                                </td>
                                            ';
                                            ?>
                                            <td>
                                                <button onclick='alertDelTest(<?php echo json_encode($soilTItem["stNo"]); ?>,<?php echo json_encode($soilTItem["stResult"]); ?>)' class="btn btn-danger btn-sm w-100">
                                                    <span class="fa fa-trash" aria-hidden="true"></span> Delete
                                                </button>
                                            </td>

                                    <?php echo '
                                            <div class="modal fade" id="viewResult' . $soilTItem['stNo'] . '" tabindex="-1" role="dialog">
												<div class="modal-dialog modal-xl">
													<!-- Modal content-->
													<div class="modal-content" >
														<div class="modal-header">
															<button type="button" class="close" data-dismiss="modal">&times;</button>
														</div>
														<div class="modal-body modal-body-sub_agile">
															<iframe border="0" width="100%" height="500px" src="' . $soilTItem['stResult'] . '">

															</iframe>
														</div>
													</div>
												</div>
											</div>
                                        </tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="7">
													<h3 class="text-center text-danger">No Soil Test History Found </h3>
												</td></tr>';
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

    <div class="modal fade" id="add-result">
        <div class="modal-dialog">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Result</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="stNo" value="<?php echo $_GET['stNo']; ?>">

                        <div class="custom-file mt-3">
                            <input type="file" class="custom-file-input" id="stResult-input" name="myFile">
                            <label class="custom-file-label" for="stResult-input">Select Result File</label>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <a href="soilTest.php" class="text-decoration-none">
                            <button type="button" class="btn btn-default"> Close</button>
                        </a>

                        <button type="submit" class="btn btn-primary" name="addresult">Add Result</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- brdegory Update code ended -->


    <!-- Main JS Script Files -->
    <?php include('includes/script.php'); ?>
    <script>
        function alertAddResult(q) {
            Swal.fire({
                    title: 'Are you sure ?',
                    text: "You want to upload result ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "soilTest.php?stNo=" + q;
                    }
                })
        }

        function alertDelTest(q, f) {
            Swal.fire({
                    title: 'Are you sure ?',
                    text: "You want to delete test ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "soilTest.php?delId=" + q + "&f=" + f;
                    }
                })
        }
    </script>

    <?php
    if (isset($_GET['stNo'])) {
        echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#add-result").modal("show");
              });
            </script>
        ';
    }

    ?>
</body>

</html>