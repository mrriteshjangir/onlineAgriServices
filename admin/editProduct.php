<?php
include("../config.php");

$thisPage = 'Edit Product';

$pid = $_GET['proId'];

include("components/verifyUser.php");

if (isset($_POST['update'])) {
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


    $sql = "UPDATE products SET proTitle='$proTitle',catId=$catId,scatId=$scatId,proWgtUnt='$proWgtUnt',proWgtVal=$proWgtVal,proMrp=$proMrp,proPrice=$proPrice,proQty=$proQty,brdId='$brdId',proDtls='$proDtls',proUses='$proUses',proTechSpec='$proTechSpec',proSrvTyp='$proSrvTyp',proSrvBy='$proSrvBy',proSrvDtn=$proSrvDtn,updatedAt=now() WHERE proId=$pid";
    if ($conn->query($sql) === TRUE) {

        if (empty($_FILES['myFile']['name'][0])) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Product Updated <b>' . $proTitle . '</b> has added successfully.';

            header('Location: products.php');
            die();
        } else {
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
                    $imgSql = "INSERT INTO productimages(proId,proImgUrl,createdAt)VALUES($pid,'$path',now())";
                    if ($conn->query($imgSql) === TRUE) {
                        $status = 1;
                    } else {
                        echo "The SQL is " . $imgSql . " & Error is " . $conn->error;
                    }
                }
            }

            if ($status == 1) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'Product Updated <b>' . $proTitle . '</b> has added successfully.';

                header('Location: products.php');
                die();
            }
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

        echo $conn->error;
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
                                <?php
                                $getPro = "SELECT products.*,category.*,subcategory.* FROM ((products
                            INNER JOIN category ON products.catId = category.catId)
                            INNER JOIN subcategory ON products.scatId = subcategory.scatId) WHERE proId = $pid";
                                $resultPro = $conn->query($getPro);
                                if ($resultPro->num_rows > 0) {
                                    while ($prow = $resultPro->fetch_assoc()) {
                                ?>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label>Uploaded Images</label>
                                                <div class="d-flex justify-content-around flex-wrap">
                                                    <?php
                                                    $getImg = "SELECT * FROM productimages WHERE proId ='$pid'";
                                                    $resultImg = $conn->query($getImg);
                                                    if ($resultImg->num_rows > 0) {
                                                        $noimg = '';
                                                        while ($irow = $resultImg->fetch_assoc()) {
                                                    ?>
                                                            <div>
                                                                <img class="proImg" src="<?php echo $irow['proImgUrl']; ?>">
                                                                <button type="button" class="btn btn-danger btn-sm float-right" onclick='alertDelProImg(<?php echo $irow["proImgId"]; ?>,<?php echo json_encode($irow["proImgUrl"]); ?>)'>
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </div>

                                                    <?php
                                                        }
                                                    } else {
                                                        $noimg = '';
                                                    }
                                                    ?>
                                                </div>
                                                <hr>
                                                <label>New Selected Images</label>
                                                <div class="d-flex justify-content-around flex-wrap gallery">
                                                </div>
                                                <hr>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="form-group">
                                                    <label>Product Title <sup><b class="text-danger">*</b></sup></label>
                                                    <input type="text" class="form-control" placeholder="Enter Product Title" name='proTitle' value="<?php echo $prow['proTitle']; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="proImages">Select Product Images </label>
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input accept="image/*" type="file" class="custom-file-input" id="proImages" name="myFile[]" multiple <?php echo $noimg; ?>>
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
                                                        $fetch = "SELECT * FROM category ORDER BY catTitle";
                                                        $result = $conn->query($fetch);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo '<option value="' . $row['catId'] . '"';
                                                                if ($row['catId'] == $prow['catId']) {
                                                                    echo "selected";
                                                                }
                                                                echo '>' . $row['catTitle'] . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Select Sub Category <sup><b class="text-danger">*</b></sup></label>
                                                    <select class="form-control" id="getSubCat" name="scatId" required>
                                                        <option value="<?php echo $prow['scatId']; ?>">
                                                            <?php echo $prow['scatTitle']; ?>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Product Weight Unit <sup><b class="text-danger">*</b></sup></label>
                                                    <select class="form-control" onchange="getUnit(this.value)" name="proWgtUnt" required>
                                                        <option value="0" selected disabled>-: Select Any One :-</option>
                                                        <option value="not applicable" <?php if ($prow['proWgtUnt'] == 'not applicable') {
                                                                                            echo 'selected';
                                                                                        } ?>>Not Applicable</option>
                                                        <option value="pc" <?php if ($prow['proWgtUnt'] == 'pc') {
                                                                                echo 'selected';
                                                                            } ?>>Piece</option>
                                                        <option value="gt" <?php if ($prow['proWgtUnt'] == 'gt') {
                                                                                echo 'selected';
                                                                            } ?>>Gigatonne</option>
                                                        <option value="mt" <?php if ($prow['proWgtUnt'] == 'mt') {
                                                                                echo 'selected';
                                                                            } ?>>Megatonne</option>
                                                        <option value="t" <?php if ($prow['proWgtUnt'] == 't') {
                                                                                echo 'selected';
                                                                            } ?>>Tonne</option>
                                                        <option value="kg" <?php if ($prow['proWgtUnt'] == 'kg') {
                                                                                echo 'selected';
                                                                            } ?>>Kilogram</option>
                                                        <option value="gm" <?php if ($prow['proWgtUnt'] == 'gm') {
                                                                                echo 'selected';
                                                                            } ?>>Gram</option>
                                                        <option value="mg" <?php if ($prow['proWgtUnt'] == 'mg') {
                                                                                echo 'selected';
                                                                            } ?>>Milligram</option>
                                                        <option value="µg" <?php if ($prow['proWgtUnt'] == 'µg') {
                                                                                echo 'selected';
                                                                            } ?>>Microgram</option>
                                                        <option value="ng" <?php if ($prow['proWgtUnt'] == 'ng') {
                                                                                echo 'selected';
                                                                            } ?>>Nanogram</option>
                                                        <option value="pg" <?php if ($prow['proWgtUnt'] == 'pg') {
                                                                                echo 'selected';
                                                                            } ?>>Picogram</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Product Weight Value <sup><b class="text-danger">*</b></sup></label>
                                                    <?php
                                                    if ($prow['proWgtVal'] != 0) {
                                                        $wdis = '';
                                                    } else {
                                                        $wdis = 'disabled';
                                                    }
                                                    ?>
                                                    <input id='weightValue' type="number" value="<?php if ($prow['proWgtVal'] != 0) {
                                                                                                        echo $prow['proWgtVal'];
                                                                                                    } ?>" class="form-control" placeholder="Enter Product Weight Value" name="proWgtVal" <?php echo $wdis ?>>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Product MRP</label>
                                                    <input type="number" class="form-control" value="<?php echo $prow['proMrp'] ?>" placeholder="Enter Product MRP" name="proMrp" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Product Price</label>
                                                    <input type="number" class="form-control" value="<?php echo $prow['proPrice'] ?>" placeholder="Enter Product Price" name="proPrice" required>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Product Quantity</label>
                                                    <input type="number" class="form-control" value="<?php echo $prow['proQty'] ?>" placeholder="Enter Product Quentity" name="proQty" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Product Brand Name</label>
                                                    <select class="form-control" name="brdId" required>
                                                        <option value="none" disabled selected> -: Select Any One :- </option>
                                                        <?php
                                                        $fetch = "SELECT * FROM brand ORDER BY brdName";
                                                        $result = $conn->query($fetch);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo '<option value="' . $row['brdId'] . '"';
                                                                if ($row['brdId'] == $prow['brdId']) {
                                                                    echo "selected";
                                                                }
                                                                echo '>' . $row['brdName'] . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox mb-2">
                                                        <input class="custom-control-input" type="checkbox" name="details" id="proDtls" <?php if ($prow['proDtls'] !='0') {
                                                                                                                                echo "checked";
                                                                                                                            } ?>>
                                                        <label for="proDtls" class="custom-control-label">Product Details</label>
                                                    </div>
                                                    <div class="d-not" id="textProDtls" <?php if ($prow['proDtls'] !='0') {
                                                                                                echo "style='display:block'";
                                                                                            } ?>>
                                                        <textarea class="summernote form-control" rows="3" placeholder="Enter Product Details" name="proDtls"><?php if ($prow['proDtls'] !='0') {
                                                                                                                                                                    echo trim($prow['proDtls']);
                                                                                                                                                                } ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox mb-2">
                                                        <input class="custom-control-input" type="checkbox" name="uses" id="proUses" <?php if ($prow['proUses'] !='0') {
                                                                                                                                echo "checked";
                                                                                                                            } ?>>
                                                        <label for="proUses" class="custom-control-label">Product Uses</label>
                                                    </div>
                                                    <div class="d-not" id="textProUses" <?php if ($prow['proUses'] !='0') {
                                                                                                echo "style='display:block'";
                                                                                            } ?>>
                                                        <textarea class="summernote form-control" rows="3" placeholder="Enter Product Uses" name="proUses"><?php if ($prow['proUses'] !='0') {
                                                                                                                                                                echo trim($prow['proUses']);
                                                                                                                                                            } ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox mb-2">
                                                        <input class="custom-control-input" type="checkbox" name="tech" id="proTechSpec" <?php if ($prow['proTechSpec'] !='0') {
                                                                                                                                    echo "checked";
                                                                                                                                } ?>>
                                                        <label for="proTechSpec" class="custom-control-label">Product Technical Specification</label>
                                                    </div>
                                                    <div class="d-not" id="textProTechSpec" <?php if ($prow['proTechSpec'] !='0') {
                                                                                                    echo "style='display:block'";
                                                                                                } ?>>
                                                        <textarea class="summernote form-control" rows="3" placeholder="Enter Product Technical Specification" name="proTechSpec"><?php if ($prow['proTechSpec'] !='0') {
                                                                                                                                                                                        echo trim($prow['proTechSpec']);
                                                                                                                                                                                    } ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="d-block">Product Service Type <sup><b class="text-danger">*</b></sup></label>
                                                <div class="form-check form-check-inline">
                                                    <div class="custom-control custom-radio">
                                                        <input class="custom-control-input" type="radio" id="warranty" value="warranty" name="proSrvTyp" required <?php if ($prow['proSrvTyp'] == 'warranty') {
                                                                                                                                                                        echo 'checked';
                                                                                                                                                                    } ?>>
                                                        <label for="warranty" class="custom-control-label">Warranty</label>
                                                    </div>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <div class="custom-control custom-radio">
                                                        <input class="custom-control-input" type="radio" id="guarantee" value="guarantee" name="proSrvTyp" <?php if ($prow['proSrvTyp'] == 'guarantee') {
                                                                                                                                                                echo 'checked';
                                                                                                                                                            } ?>>
                                                        <label for="guarantee" class="custom-control-label">Guarantee</label>
                                                    </div>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <div class="custom-control custom-radio">
                                                        <input class="custom-control-input" type="radio" id="none" value="not available" name="proSrvTyp" <?php if ($prow['proSrvTyp'] == 'not available') {
                                                                                                                                                                echo 'checked';
                                                                                                                                                            } ?>>
                                                        <label for="none" class="custom-control-label">None</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Product Service by</label>
                                                    <?php
                                                    if ($prow['proSrvBy'] !='0') {
                                                        $psb = '';
                                                    } else {
                                                        $psb = 'disabled';
                                                    }
                                                    ?>
                                                    <select class="form-control" id="proSrvBy" name="proSrvBy" <?php echo $psb; ?>>
                                                        <option value="days" <?php if ($prow['proSrvBy'] == 'days') {
                                                                                    echo 'selected';
                                                                                } ?>>Days</option>
                                                        <option value="months" <?php if ($prow['proSrvBy'] == 'months') {
                                                                                    echo 'selected';
                                                                                } ?>>Months</option>
                                                        <option value="years" <?php if ($prow['proSrvBy'] == 'years') {
                                                                                    echo 'selected';
                                                                                } ?>>Years</option>
                                                        <option value="life time" <?php if ($prow['proSrvBy'] == 'life time') {
                                                                                        echo 'selected';
                                                                                    } ?>>Life Time</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Product Service Duration</label>
                                                    <?php
                                                    if ($prow['proSrvDtn'] != 0) {
                                                        $psd = '';
                                                        $psdVal = $prow['proSrvDtn'];
                                                    } else {
                                                        $psd = 'disabled';
                                                        $psdVal = null;
                                                    }
                                                    ?>
                                                    <input type="number" class="form-control" value="<?php echo $psdVal; ?>" placeholder="Enter Product Service Duration" id="proSrvDtn" name="proSrvDtn" <?php echo $psd; ?>>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-success mr-3" name="update">Update Product</button>
                                        <button type="reset" class="btn btn-warning">Reset</button>

                                <?php
                                        echo "<script> 
                                        var pdtls = '";
                                        if ($prow['proDtls'] != 0) {
                                            echo $prow['proDtls'];
                                        } else {
                                            echo null;
                                        }
                                        echo "'  var puses = '";
                                        if ($prow['proUses'] != 0) {
                                            echo $prow['proUses'];
                                        } else {
                                            echo null;
                                        }
                                        echo "'  var pkeys = '";
                                        if ($prow['proKeys'] != 0) {
                                            echo $prow['proDKeys'];
                                        } else {
                                            echo null;
                                        }
                                        echo "'  var ptechspec = '";
                                        if ($prow['proTechSpec'] != 0) {
                                            echo $prow['proTechSpec'];
                                        } else {
                                            echo null;
                                        }
                                        echo "'
                                </script>";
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

        var life = document.getElementById('proSrvBy');
        life.addEventListener("change", function() {
            if (life.value == 'life time') {
                document.getElementById('proSrvDtn').setAttribute('disabled', 'true');
            } else {
                document.getElementById('proSrvDtn').removeAttribute('disabled');
            }
        });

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