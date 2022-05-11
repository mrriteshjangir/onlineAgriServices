<?php
require_once('./config.php');

$thisPage = 'About Us';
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

    <!-- Main Page Code Starts -->
    <!-- Start Banner-2 -->
    <?php include('components/banner-2.php'); ?>
    <!-- Banner-2 End -->
    <!-- about page -->
    <!-- welcome -->
    <div class="welcome">
        <div class="container">
            <!-- tittle heading -->
            <h3 class="tittle-w3l">Welcome to our Site
                <span class="heading-style">
                    <i></i>
                    <i></i>
                    <i></i>
                </span>
            </h3>
            <!-- //tittle heading -->
            <div class="w3l-welcome-info">
                <div class="col-sm-6 col-xs-6 welcome-grids">
                    <div class="welcome-img">
                        <img src="./dist/images/banner-2.jpg" class="img-responsive zoom-img" alt="">
                    </div>
                </div>
                <div class="col-sm-6 col-xs-6 welcome-grids">
                    <div class="welcome-img">
                        <img src="./dist/images/abount.png" class="img-responsive zoom-img" alt="">
                    </div>
                </div>
                <div class="clearfix"> </div>
            </div>
            <div class="w3l-welcome-text">
                <p>
                    <b>Vision : </b> Empower Every Farmer to Achieve more Productivity, Yield and Income.
                </p>

                <p>
                    <b><?php echo $projectName; ?></b> is founded by a team of avid entrepreneurs in the year 2021. <b><?php echo $projectName; ?></b> is India’s largest Agri Inputs Marketplace Platform providing a wide choice of quality inputs to farmers at their doorstep. <b><?php echo $projectName; ?></b> is bringing accessibility of quality agricultural products and personalized advisory by leveraging its Technology offering for
                    farmer empowerment.
                </p>

                <p>

                    We providing details about mostly usable products related to the Agricultural. Our portfolio offering includes a broad range of Seeds, Plant Protection, Plant Nutrition, and Agri Implements. Our clientele includes farmers, nurseries, FPOs, NGOs, and other institutional growers<br>
                </p>

                <p>
                    <b><?php echo $projectName; ?></b> Technology Platform is driving efficiencies of Agri Inputs manufacturers in the areas of distribution, marketing, and operations with data-driven business intelligence. Our data strategy enables various stakeholders of Agri value chain to come together and build an end to end ecosystem for the farming community and driving sustainable agriculture.

                </p>


            </div>
        </div>
    </div>
    <!-- //welcome -->
    <!-- Main Page Code Ends -->

    <!-- Start JS Scripts -->
    <?php include('components/footer.php'); ?>
    <!-- End Js Scripts -->
    <!-- Start Footer -->
    <?php include('includes/script.php'); ?>
    <!-- End Footer -->
</body>

</html>