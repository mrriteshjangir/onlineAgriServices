<?php
require_once('./config.php');
$thisPage = ' Products';

$listOf = 'all';
if (isset($_POST['category'])) {
    $getBy = 'catId';
    $pizza = explode('*', $_POST['category']);
    $listOf = $pizza[0];
} elseif (isset($_POST['subcategory'])) {
    $getBy = 'scatId';
    $pizza = explode('*', $_POST['subcategory']);
    $listOf = $pizza[0];
} elseif (isset($_POST['brand'])) {
    $getBy = 'brdId';
    $pizza = explode('*', $_POST['brand']);
    $listOf = $pizza[0];
} elseif (isset($_GET['search'])) {
    $getBy = 'catName';
    $listOf = $_GET['search'];
}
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
                    <li><?php
                        if (isset($_POST['searchKey'])) {
                            echo 'Search by <i>' . $_POST['searchKey'] . '</i>';
                        } else if ($listOf == 'all') {
                            echo 'All Products';
                        } else {
                            echo $pizza[1];
                        }
                        ?></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- //page -->
    <!-- Main Page Code Starts -->
    <div class="ads-grid">
        <div class="container">
            <?php
            if (isset($_POST['searchKey'])) {
                echo '<h3 class="tittle-w3l">Search Result by <i class="text-warning">' . $_POST['searchKey'] . '</i>
                <span class="heading-style">
                    <i></i>
                    <i></i>
                    <i></i>
                </span>
            </h3>';
            }
            ?>
            <div class="agileinfo-ads-display col-md-12 w3l-rightpro">
                <div class="wrapper">
                    <!-- first section -->

                    <?php
                    if (isset($_POST['searchKey'])) {
                        $sql = "SELECT * FROM products as p 
                        INNER JOIN category as c ON p.catId = c.catId 
                        INNER JOIN subcategory as s ON p.scatId = s.scatId 
                        LEFT JOIN brand as b ON p.brdId = b.brdId
                        WHERE p.proTitle LIKE '" . $_POST['searchKey'] . "%' ORDER BY proId DESC";
                    } else if ($listOf == 'all') {
                        $sql = "SELECT * FROM products as p 
                        INNER JOIN category as c ON p.catId = c.catId 
                        INNER JOIN subcategory as s ON p.scatId = s.scatId 
                        LEFT JOIN brand as b ON p.brdId = b.brdId
                        ORDER BY p.proId DESC";
                    } else {
                        $sql = "SELECT * FROM products as p 
                        INNER JOIN category as c ON p.catId = c.catId 
                        INNER JOIN subcategory as s ON p.scatId = s.scatId 
                        LEFT JOIN brand as b ON p.brdId = b.brdId
                        WHERE p.$getBy = '$listOf' ORDER BY proId DESC";
                    }


                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>

                            <div class="col-xs-4 product-men ">
                                <div class="men-pro-item simpleCart_shelfItem mb-2">
                                    <div class="men-thumb-item">
                                        <?php
                                        $sql2 = "SELECT * FROM productimages WHERE proId = " . $row['proId'] . " LIMIT 1";
                                        $result2 = $conn->query($sql2);
                                        if ($result2->num_rows > 0) {
                                            while ($row2 = $result2->fetch_assoc()) {
                                                echo '<img src="admin/' . $row2['proImgUrl'] . '" alt="">';
                                            }
                                        }
                                        ?>
                                        <div class="men-cart-pro">
                                            <div class="inner-men-cart-pro">
                                                <a href="details.php?q=<?php echo $row['proTitle']; ?>" class="link-product-add-cart">Quick View</a>
                                            </div>
                                        </div>
                                        <span class="product-new-top"><?php echo $row['proWgtVal'] . $row['proWgtUnt'] ?></span>
                                    </div>
                                    <div class="item-info-product ">
                                        <h4>
                                            <a href="details.php?q=<?php echo $row['proTitle']; ?>"><?php echo $row['proTitle']; ?></a>
                                        </h4>
                                        <div class="info-product-price">
                                            <span class="item_price">₹ <?php echo $row['proPrice']; ?></span>
                                            <del>₹ <?php echo $row['proMrp']; ?></del>
                                        </div>
                                        <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                                            <?php include('components/addToCart.php'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<diV class='text-center'><h1 class='text-center text-danger'>No Product Found</h1>
                            <a href='products.php'><button class='btn btn-primary btn-sm mt-3'>Products</button></a></div>";
                    }
                    ?>
                    <div class="clearfix"></div>

                </div>
            </div>
        </div>
    </div>
    <!-- Main Page Code Ends -->

    <!-- Start JS Scripts -->
    <?php include('components/footer.php'); ?>
    <!-- End Js Scripts -->
    <!-- Start Footer -->
    <?php include('includes/script.php'); ?>
    <!-- End Footer -->
</body>

</html>