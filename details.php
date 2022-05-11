<?php
require_once('./config.php');

$thisPage = $_GET['q'];

$thisPageTitle='details';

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
                        <a href="products.php">Products</a>
                        <i>|</i>
                    </li>
                    <li><?php echo $_GET['q']; ?></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- //page -->
    <!-- Single Page -->
    <div class="banner-bootom-w3-agileits">
        <?php
        $title = $_GET['q'];
        $subcategory = 0;
        $sql = "SELECT products.*,brand.* FROM products
        INNER JOIN brand ON products.brdId = brand.brdId WHERE proTitle='$title'";

        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $subcategory = $row['scatId'];
                echo '
        <div class="container">
            <!-- //tittle heading -->
            <div class="col-md-5 single-right-left ">
                <div class="grid images_3_of_2">
                    <div class="flexslider">
                        <ul class="slides">';
                $sql2 = "SELECT * FROM productimages WHERE proId = " . $row['proId'] . "";
                $result2 = $conn->query($sql2);
                if ($result2->num_rows > 0) {
                    while ($row2 = $result2->fetch_assoc()) {
                        echo '
                            <li data-thumb="admin/' . $row2['proImgUrl'] . '">
                                <div class="thumb-image">
                                    <img src="admin/' . $row2['proImgUrl'] . '" data-imagezoom="true" class="img-responsive" alt="">
                                </div>
                            </li>';
                    }
                }
                echo '                            
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-7 single-right-left simpleCart_shelfItem">
                <h3>' . $row['proTitle'] . ' - ' . $row['proWgtVal'] . $row['proWgtUnt'] . '</h3>
                <div class="single-infoagile">
                    <ul>
                        <li>
                            Sold and fulfilled by ' . $row['brdName'] . '
                        </li>
                    </ul>

                    <div class="occasion-cart mb-2">
                        <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                            <form action="" method="post">
                                <fieldset>
                                    <input type="hidden" name="proId" value="' . $row['proId'] . '" />
                                    <input type="submit" name="addToCart" value="Add to cart" class="button" />
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="product-single-w3l">
                ';
                if ($row['proDtls'] != '0') {
                    echo ' <p>
                         <i class="fa fa-hand-o-right" aria-hidden="true"></i><label>Product Details</label>.
                     </p>' . $row['proDtls'];
                }
                if ($row['proUses'] != '0') {
                    echo ' <p>
                          <i class="fa fa-hand-o-right" aria-hidden="true"></i><label>Product Uses</label>.
                      </p>' . $row['proUses'];
                }
                if ($row['proTechSpec'] != '0') {
                    echo ' <p>
                          <i class="fa fa-hand-o-right" aria-hidden="true"></i><label>ProductTechnical Specification</label>.
                      </p>' . $row['proTechSpec'];
                }
                echo '
                </div>
            </div>
            <div class="clearfix"> </div>
        </div>';
            }
        }
        ?>
    </div>

    <!-- //Single Page -->
    <div class="featured-section" id="projects">
        <div class="container">
            <!-- tittle heading -->
            <h3 class="tittle-w3l"> Similar Products
                <span class="heading-style">
                    <i></i>
                    <i></i>
                    <i></i>
                </span>
            </h3>
            <!-- //tittle heading -->
            <div class="content-bottom-in" id="buyNew">
                <ul id="flexiselDemo1">
                    <?php
                    $sql = "SELECT * FROM products WHERE scatId='$subcategory' ORDER BY proId DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '
					<li>
						<div class="w3l-specilamk">
							<div class="speioffer-agile">
								<a href="details.php?q=' . $row['proTitle'] . '">
								';
                            $sql2 = "SELECT * FROM productimages WHERE proId = " . $row['proId'] . " LIMIT 1";
                            $result2 = $conn->query($sql2);
                            if ($result2->num_rows > 0) {
                                while ($row2 = $result2->fetch_assoc()) {
                                    echo '
									<img src="admin/' . $row2['proImgUrl'] . '" alt="' . $row['proTitle'] . '">
								';
                                }
                            }
                            echo '
								</a>
							</div>
							<div class="product-name-w3l">
								<h5>
									<a href="details.php?q=' . $row['proTitle'] . '">' . $row['proTitle'] . ' , ' . $row['proWgtVal'] . $row['proWgtUnt'] . '</a>
								</h5>
								<div class="w3l-pricehkj">
									<h6>₹ ' . $row['proPrice'] . '</h6>
									<p>Save ₹ ' . ((int)$row['proMrp'] - (int)$row['proPrice']) . '</p>
								</div>
								<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                                    <form action="" method="post">
                                        <fieldset>
                                            <input type="hidden" name="proId" value="' . $row['proId'] . '" />
                                            <input type="submit" name="addToCart" value="Add to cart" class="button" />
                                        </fieldset>
                                    </form>
                                </div>
							</div>
						</div>
					</li>
					';
                        }
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
    <!-- special offers -->


    <!-- //special offers -->

    <!-- Main Page Code Starts -->
    <!-- Main Page Code Ends -->

    <!-- Start JS Scripts -->
    <?php include('components/footer.php'); ?>
    <!-- End Js Scripts -->
    <!-- Start Footer -->
    <?php include('includes/script.php'); ?>
    <!-- End Footer -->
</body>

</html>