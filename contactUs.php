<?php
require_once('./config.php');
$thisPage = 'Contact Us';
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

    <!-- Start Banner-2 -->
    <?php include('components/banner-2.php'); ?>
    <!-- Banner-2 End -->
    
    <!-- Main Page Code Starts -->
    <div class="contact-w3l">
        <div class="container">
            <!-- tittle heading -->
            <h3 class="tittle-w3l">Contact Us
                <span class="heading-style">
                    <i></i>
                    <i></i>
                    <i></i>
                </span>
            </h3>
            <!-- //tittle heading -->
            <!-- contact -->
            <div class="contact agileits">
                <div class="contact-agileinfo">
                    <div class="contact-right wthree">
                        <div class="col-xs-7 contact-text w3-agileits">
                            <h4>GET IN TOUCH :</h4>
                            <?php
                            $sql = "SELECT * from admin_data Where admId=1";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo '
                                        <p>
                                            <i class="fa fa-map-marker"></i> ' . $row['shope_no'] . ' ' . $row['street_name'] . ', ' . $row['area_name'] . ', ' . $row['city_name'] . '  - ' . $row['pin_code'] . ', ' . $row['state_name']  .'</p>
                                        <p>
                                            <i class="fa fa-mobile"></i> Mobile : +91 ' . $row['admMobile'] . '</p>
                                        
                                        <p>    <i class="fa fa-envelope-o"></i> Email :
                                            <a href="mailto:' . $row['admEmail'] . '">' . $row['admEmail'] . '</a>
                                        </p>
                                    </div>';
                                }
                            }
                            ?>
                            <div class="col-xs-5 contact-agile">
                                <img src="dist/images/contact2.jpg" alt="">
                            </div>
                            <div class="clearfix"> </div>
                        </div>
                    </div>
                </div>
                <!-- //contact -->
            </div>
        </div>
        <!-- map -->
        <div class="map w3layouts">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15282235.484855777!2d73.72320398541733!3d20.75020545838404!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30635ff06b92b791%3A0xd78c4fa1854213a6!2sIndia!5e0!3m2!1sen!2sin!4v1648958529467!5m2!1sen!2sin" allowfullscreen></iframe>
        </div>
        <!-- //map -->

        <!-- Main Page Code Ends -->

        <!-- Start JS Scripts -->
        <?php include('components/footer.php'); ?>
        <!-- End Js Scripts -->
        <!-- Start Footer -->
        <?php include('includes/script.php'); ?>
        <!-- End Footer -->
</body>

</html>