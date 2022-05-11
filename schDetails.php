<?php
require_once('./config.php');

$thisPage = $_GET['t'];

$thisPageTitle = 'schDetails';

require("./components/addToCart.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- CSS Styles -->
    <?php include('includes/style.php'); ?>
    <!-- End CSS Styles -->
</head>

<body>
    <!-- Start Header -->
    <?php include('components/header.php'); ?>
    <!-- End Header -->
    <!-- banner-2 -->
    <div class="page-head_agile_info_w3l">

    </div>
    <!-- //banner-2 -->
    <!-- page -->
    <div class="services-breadcrumb">
        <div class="agile_inner_breadcrumb">
            <div class="container">
                <ul class="w3_short">
                    <li>
                        <a href="index.php">Home</a>
                        <i>|</i>
                    </li>
                    <li>
                        <a href="schemes.php">Schemes</a>
                        <i>|</i>
                    </li>
                    <li><?php echo $_GET['t']; ?></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- //page -->
    <!-- Single Page -->
    <div class="container">
        <?php
        $schNo = $_GET['q'];

        $sql = "SELECT * FROM schemes WHERE schNo='$schNo'";

        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="col-md-12 mb-2 mt-2">
                    <h2>
                        <?php echo $row['schTitle']; ?>
                    </h2>
                    <p class="text-danger">Added On : <?php
                                        $oD = $row['createdAt'];
                                        $dt = new DateTime($oD);
                                        $date = $dt->format('d/m/Y');
                                        echo $date;
                                        ?></p>
                </div>
                <div class="col-md-12 mb-2">
                    <img src="admin/<?php echo $row['schImage']; ?>" alt="" class="img-responsive">
                </div>
                
                <div class="col-md-12">
                    <p>
                        <?php echo $row['schDetails']; ?>
            </p>
                </div>
        <?php
            }
        }
        ?>
    </div>
    <!-- Start JS Scripts -->
    <?php include('components/footer.php'); ?>
    <!-- End Js Scripts -->
    <!-- Start Footer -->
    <?php include('includes/script.php'); ?>
    <!-- End Footer -->
</body>

</html>