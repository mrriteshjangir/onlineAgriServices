<?php
require_once('../config.php');

$thisPage = 'Add Product';

include("components/verifyUser.php");

if (isset($_POST['submit'])) {
    $proTitle = mysqli_real_escape_string($conn, $_POST['proTitle']);
    $catId = mysqli_real_escape_string($conn, $_POST['catId']);
    $scatId = mysqli_real_escape_string($conn, $_POST['scatId']);
    $proWgtUnt = mysqli_real_escape_string($conn, $_POST['proWgtUnt']);
    if (empty($_POST['proWgtVal'])) {
        $proWgtVal = 0;
    } else {
        $proWgtVal = mysqli_real_escape_string($conn, $_POST['proWgtVal']);
    }
    $proMrp = mysqli_real_escape_string($conn, $_POST['proMrp']);
    $proPrice = mysqli_real_escape_string($conn, $_POST['proPrice']);
    $proQty = mysqli_real_escape_string($conn, $_POST['proQty']);
    $brdId = mysqli_real_escape_string($conn, $_POST['brdId']);
    if (!isset($_POST['details'])) {
        $proDtls = 0;
    } else {
        $proDtls = mysqli_real_escape_string($conn, $_POST['proDtls']);
    }
    if (!isset($_POST['uses'])) {
        $proUses = 0;
    } else {
        $proUses = mysqli_real_escape_string($conn, $_POST['proUses']);
    }
    
    if (!isset($_POST['tech'])) {
        $proTechSpec = 0;
    } else {
        $proTechSpec = mysqli_real_escape_string($conn, $_POST['proTechSpec']);
    }

    $proSrvTyp = mysqli_real_escape_string($conn, $_POST['proSrvTyp']);

    if ($proSrvTyp == 'not available') {
        $proSrvBy = 0;
        $proSrvDtn = 0;
    } else {
        $proSrvBy = mysqli_real_escape_string($conn, $_POST['proSrvBy']);
        if ($proSrvBy == 'life time') {
            $proSrvDtn = 0;
        } else {
            $proSrvDtn = mysqli_real_escape_string($conn, $_POST['proSrvDtn']);
        }
    }


    $sql = "INSERT INTO products(proTitle,catId,scatId,proWgtUnt,proWgtVal,proMrp,proPrice,proQty,brdId,proDtls,proUses,proTechSpec,proSrvTyp,proSrvBy,proSrvDtn,createdAt)
        VALUES('$proTitle',$catId,$scatId,'$proWgtUnt',$proWgtVal,$proMrp,$proPrice,$proQty,'$brdId','$proDtls','$proUses','$proTechSpec','$proSrvTyp','$proSrvBy',$proSrvDtn,now())";

    if ($conn->query($sql) === TRUE) {
        $last_id = mysqli_insert_id($conn);

        $dir = 'uploads/img/products/';
        $status = -1;
        $files = array_filter($_FILES['myFile']['name']);
        $total = count($files);
        $rand = 0000;

        for ($i = 0; $i < $total; $i++) {

            $temp = explode(".", $_FILES['myFile']['name'][$i]);

            // $rand = rand(11111, 99999);

            $newFileName = "PROD-" . round(microtime(true)) . "-" . $rand++ . "." . end($temp);

            $path = $dir . $newFileName;

            $ext = pathinfo($_FILES['myFile']['name'][$i], PATHINFO_EXTENSION);

            if ($_FILES['myFile']['size'][$i] == NULL) {
                $status = 0;
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = "Product image is mandatory";
            } else if ($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'svg') {
                if (!file_exists($path)) {
                    if ($_FILES['myFile']['size'][$i] < !2000000) {
                        $status = 0;
                        $_SESSION['note_type'] = 'error';
                        $_SESSION['note_text'] = "The limit file is exiced.The allowed size is 2 MB.";
                    }
                } else {
                    $status = 0;
                    $_SESSION['note_type'] = 'error';
                    $_SESSION['note_text'] = "This file is already in uploaded.";
                }
            } else {
                $status = 0;
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = "This " . $ext . " file type is not allowed";
            }
            if (move_uploaded_file($_FILES['myFile']['tmp_name'][$i], $path)) {
                $imgSql = "INSERT INTO productimages(proId,proImgUrl,createdAt)VALUES($last_id,'$path',now())";
                if ($conn->query($imgSql) === TRUE) {
                    $status = 1;
                } else {
                    echo "The SQL is " . $imgSql . " & Error is " . $conn->error;
                }
            }
        }

        if ($status == 1) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'New Product <b>' . $proTitle . '</b> has added successfully.';

            header('Location: products.php');
            die();
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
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
        .d-not {
            display: none;
        }
    </style>
    <script>
        function showSubCat(catId) {
            if (catId == "") {
                var ele = document.getElementById("getSubCat");
                ele.setAttribute('disabled', 'true');
                return;
            }
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var ele = document.getElementById("getSubCat");
                    ele.removeAttribute('disabled');
                    ele.innerHTML = this.responseText;
                }
            }
            xmlhttp.open("GET", "components/populateSubCategory.php?i=" + catId, true);
            xmlhttp.send();
        }
    </script>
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
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-around flex-wrap gallery">

                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label>Product Title <sup><b class="text-danger">*</b></sup></label>
                                            <input type="text" class="form-control" placeholder="Enter Product Title" name='proTitle' required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="proImages">Select Product Images <sup><b class="text-danger">*</b></sup></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input accept="image/*" type="file" class="custom-file-input" id="proImages" name="myFile[]" multiple required>
                                                    <label class="custom-file-label" for="proImages">Choose Product Images</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Select Category <sup><b class="text-danger">*</b></sup></label>
                                            <select class="form-control" onchange="showSubCat(this.value)" name="catId" required>
                                                <option value="none" disabled selected> -: Select Any One :- </option>
                                                <?php
                                                $fetch = "SELECT * FROM category ORDER By catTitle";
                                                $result = $conn->query($fetch);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo '<option value="' . $row['catId'] . '">' . $row['catTitle'] . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Select Sub Category <sup><b class="text-danger">*</b></sup></label>
                                            <select class="form-control" id="getSubCat" name="scatId" disabled required>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Product Weight Unit <sup><b class="text-danger">*</b></sup></label>
                                            <select class="form-control" onchange="getUnit(this.value)" name="proWgtUnt" required="true">
                                                <option value="0" selected disabled>-: Select Any One :-</option>
                                                <option value="not applicable">Not Applicable</option>
                                                <option value="pc">Piece</option>
                                                <option value="gt">Gigatonne</option>
                                                <option value="mt">Megatonne</option>
                                                <option value="t">Tonne</option>
                                                <option value="kg">Kilogram</option>
                                                <option value="gm">Gram</option>
                                                <option value="mg">Milligram</option>
                                                <option value="µg">Microgram</option>
                                                <option value="ng">Nanogram</option>
                                                <option value="pg">Picogram</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Product Weight Value <sup><b class="text-danger">*</b></sup></label>
                                            <input id='weightValue' type="number" class="form-control" placeholder="Enter Product Weight Value" name="proWgtVal" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Product MRP <sup><b class="text-danger">*</b></sup></label>
                                            <input type="number" class="form-control" placeholder="Enter Product MRP" name="proMrp" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Product Price <sup><b class="text-danger">*</b></sup></label>
                                            <input type="number" class="form-control" placeholder="Enter Product Price" name="proPrice" required>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Product Quantity <sup><b class="text-danger">*</b></sup></label>
                                            <input type="number" class="form-control" placeholder="Enter Product Quentity" name="proQty" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Product Brand Name <sup><b class="text-danger">*</b></sup></label>
                                            <select class="form-control" name="brdId" required>
                                                <option value="none" disabled selected> -: Select Any One :- </option>
                                                <?php
                                                $fetch = "SELECT * FROM brand ORDER BY brdName";
                                                $result = $conn->query($fetch);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo '<option value="' . $row['brdId'] . '">' . $row['brdName'] . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox mb-2">
                                                <input class="custom-control-input" name="details" type="checkbox" id="proDtls">
                                                <label for="proDtls" class="custom-control-label">Product Details</label>
                                            </div>
                                            <div class="d-not" id="textProDtls">
                                                <textarea class="summernote form-control" id="textProDtls" rows="3" placeholder="Enter Product Details" name="proDtls"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox mb-2">
                                                <input class="custom-control-input" name="uses" type="checkbox" id="proUses">
                                                <label for="proUses" class="custom-control-label">Product Uses</label>
                                            </div>
                                            <div class="d-not" id="textProUses">
                                                <textarea class="summernote form-control" id="textProUses" rows="3" placeholder="Enter Product Uses" name="proUses"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox mb-2">
                                                <input class="custom-control-input" name="tech" type="checkbox" id="proTechSpec">
                                                <label for="proTechSpec" class="custom-control-label">Product Technical Specification</label>
                                            </div>
                                            <div class="d-not" id="textProTechSpec">
                                                <textarea class="summernote form-control" id="textProTechSpec" rows="3" placeholder="Enter Product Technical Specification" name="proTechSpec"></textarea>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-block">Product Service Type <sup><b class="text-danger">*</b></sup></label>
                                        <div class="form-check form-check-inline">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input" type="radio" id="warranty" value="warranty" name="proSrvTyp" required>
                                                <label for="warranty" class="custom-control-label">Warranty</label>
                                            </div>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input" type="radio" id="guarantee" value="guarantee" name="proSrvTyp">
                                                <label for="guarantee" class="custom-control-label">Guarantee</label>
                                            </div>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input" type="radio" id="none" value="not available" name="proSrvTyp" checked>
                                                <label for="none" class="custom-control-label">None</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Product Service by</label>
                                            <select class="form-control" id="proSrvBy" name="proSrvBy" disabled>
                                                <option value="days">Days</option>
                                                <option value="months">Months</option>
                                                <option value="years">Years</option>
                                                <option value="life time">Life Time</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Product Service Duration</label>
                                            <input type="number" class="form-control" placeholder="Enter Product Service Duration" id="proSrvDtn" name="proSrvDtn" disabled>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success mr-3" name="submit">Save Product</button>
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

    <script>
        $(function() {
            // Multiple images preview in browser
            var imagesPreview = function(input, placeToInsertImagePreview) {
                if (input.files) {
                    var filesAmount = input.files.length;
                    for (i = 0; i < filesAmount; i++) {
                        var reader = new FileReader();
                        reader.onload = function(event) {
                            var htmlEn = '<div class="imgBox mb-3">';
                            htmlEn += '<img class="proImg" src="' + event.target.result + '">';
                            // htmlEn += '<button type="button" id="delImg" class="btn btn-danger btn-sm float-right">';
                            // htmlEn += '<i class="fas fa-trash"></i>';
                            // htmlEn += '</button>';
                            htmlEn += '</div>';

                            $(placeToInsertImagePreview).append(htmlEn);
                        }
                        reader.readAsDataURL(input.files[i]);
                    }
                }
            };

            $('#proImages').on('change', function() {
                $("div").remove(".imgBox");
                imagesPreview(this, 'div.gallery');
            });

            // $(document).on('click', '#delImg', function() {
            //     $(this).closest('#imgBox').remove();
            // });

        });

        function getUnit(unit) {
            var wv = document.getElementById('weightValue');
            console.log('Me');
            if (unit == '0' || unit == 'not applicable') {
                wv.setAttribute('disabled', 'true');
            } else {
                wv.removeAttribute('disabled');
            }
        }

        var wa = document.getElementById('warranty');
        wa.addEventListener("click", function() {
            if (wa.checked == true) {
                document.getElementById('proSrvDtn').removeAttribute('disabled');
                document.getElementById('proSrvBy').removeAttribute('disabled');
            }
        });

        var ga = document.getElementById('guarantee');
        ga.addEventListener("click", function() {
            if (ga.checked == true) {
                document.getElementById('proSrvDtn').removeAttribute('disabled');
                document.getElementById('proSrvBy').removeAttribute('disabled');
            }
        });

        var na = document.getElementById('none');
        if (na) {
            na.addEventListener("click", function() {
                if (na.checked == true) {
                    document.getElementById('proSrvDtn').setAttribute('disabled', 'true');
                    document.getElementById('proSrvBy').setAttribute('disabled', 'true');
                }
            });
        }

        var life = document.getElementById('proSrvBy');
        life.addEventListener("change", function() {
            if (life.value == 'life time') {
                document.getElementById('proSrvDtn').setAttribute('disabled', 'true');
            } else {
                document.getElementById('proSrvDtn').removeAttribute('disabled');
            }
        });

        var pd = document.getElementById('proDtls');
        pd.addEventListener("click", function() {
            if (pd.checked == true) {
                document.getElementById('textProDtls').style.display = "block";
            } else {
                document.getElementById('textProDtls').style.display = "none";
            }
        });

        var pu = document.getElementById('proUses');
        pu.addEventListener("click", function() {
            if (pu.checked == true) {
                document.getElementById('textProUses').style.display = "block";
            } else {
                document.getElementById('textProUses').style.display = "none";
            }
        });

        var pts = document.getElementById('proTechSpec');
        pts.addEventListener("click", function() {
            if (pts.checked == true) {
                document.getElementById('textProTechSpec').style.display = "block";
            } else {
                document.getElementById('textProTechSpec').style.display = "none";
            }
        });

    </script>

</body>

</html>