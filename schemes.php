<?php
    require_once('./config.php');
    
    $thisPage = 'Schemes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- CSS Styles -->
    <?php include('includes/style.php'); ?>
    <!-- End CSS Styles -->

    <style>
        .borderd{
            border: 2px solid darkcyan;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <!-- Start Header -->
    <?php include('components/header.php'); ?>
    <!-- End Header -->

    <!-- Start Banner-2 -->
    <?php include('components/banner-2.php'); ?>
    <!-- Banner-2 End -->

    <!-- Main Page Code Starts -->
    <div class="ads-grid">
        <div class="container">
            <div class="agileinfo-ads-display col-md-12 w3l-rightpro">
                <div class="wrapper">
                <!-- first section -->
                   
                    <?php
                    
                    $sql = "SELECT * FROM schemes ORDER BY createdAt DESC";
                    
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>

                    <div class="col-xs-4 product-men ">
                        <div class="men-pro-item simpleCart_shelfItem mb-2 borderd">
                            <div class="men-thumb-item">
                                <img src="admin/<?php echo $row['schImage']; ?>" class="img-responsive" alt="<?php echo $row['schTitle']; ?>">
                                <div class="men-cart-pro">
                                    <div class="inner-men-cart-pro">
                                        <a href="schDetails.php?q=<?php echo $row['schNo']; ?>&t=<?php echo $row['schTitle']; ?>" class="link-product-add-cart">Quick View</a>
                                    </div>
                                </div>
                                <span class="product-new-top sch-date">
                                    <?php 
                                        $oD = $row['createdAt'];
                                        $dt = new DateTime($oD);
                                        $date = $dt->format('d/m/Y'); 
                                        echo $date; 
                                    ?>
                                </span>
                            </div>
                            <div class="item-info-product ">
                                <h4>
                                    <a href="schDetails.php?q=<?php echo $row['schNo']; ?>&t=<?php echo $row['schTitle']; ?>"><?php echo $row['schTitle']; ?></a>
                                </h4>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    }else{
                        echo"<diV class='text-center'><h1 class='text-center text-danger'>No Scheme Found</h1>
                            <a href='index.php'><button class='btn btn-primary btn-sm mt-3'>Home</button></a></div>";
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