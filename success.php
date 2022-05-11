<?php
require_once('./config.php');

require_once('./components/verifyUser.php');

$thisPage = 'Order Placed';

if (isset($_COOKIE['usrInfo'])) {
    $usrId = $_COOKIE['usrInfo'];
} else {
    $usrId = $_SESSION['usrInfo']['usrId'];
}

//Last order invoice number
$lastInvoiceNo = 0;

// get recent order

$lastOrderSQL = "SELECT * FROM orders INNER JOIN adressbook ON orders.aId = adressbook.aId WHERE orders.usrId = $usrId ORDER BY orders.ordId DESC LIMIT 1";

$lastOrder = $conn->query($lastOrderSQL);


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

    <div class="privacy" style="padding-bottom:0">
        <div class="container">
            <!-- tittle heading -->
            <h3 class="tittle-w3l"><?php echo $thisPage; ?>
                <span class="heading-style">
                    <i></i>
                    <i></i>
                    <i></i>
                </span>
            </h3>
            <!-- //tittle heading -->


            <div class="checkout-right">
                <p>
                    <b>Its done ! 📦</b> ,
                </p>
                <p>
                    We are happy to inform you that your order with invoice number <b>Online Agri Services</b> has been successfully placed.
                </p>

                <p>
                    Your order is on the way.
                </p>

                <hr>

                
                <div class="row">
                <?php
                if ($lastOrder->num_rows > 0) {
                    while ($orderItem = $lastOrder->fetch_assoc()) {
                        $lastInvoiceNo = $orderItem['invoiceNo'];
                ?>
                       
                    <div class="col-lg-3 col-xs-6">
                        <p>
                            <b>
                                Shipping to
                            </b>
                        </p>
                        <br>
                        <address style="text-transform:capitalize">
                            <?php
                            echo '<b>' . $orderItem['aName'] . '</b>, <a href="tel:' . $orderItem['aMobile'] . '" style="text-decoration:none">' . $orderItem['aMobile'] . '</a>, <br>' . $orderItem['aColony'] . ' , ' . $orderItem['aArea'] . ', <br>' . $orderItem['aCity'] . ' - ' . $orderItem['aPincode'] . ', ' . $orderItem['aState'] . ' . <br> <b>Address Type : </b>' . $orderItem['aType'] . '.<br><b>Landmark : </b>' . $orderItem['aLandmark'];
                            ?>
                        </address>
                    </div>
                    <div class="col-lg-3 col-xs-6">
                        <p>
                            <b>
                                Invoice ID
                            </b>
                        </p>
                        <br>
                        <p>
                            <?php echo $orderItem['invoiceNo']; ?>
                        </p>
                    </div>
                    <div class="col-lg-3 col-xs-6">
                        <p>
                            <b>
                                Placed on
                            </b>
                        </p>
                        <br>
                        <p>
                            <?php
                            $s = $orderItem['createdAt'];
                            $dt = new DateTime($s);
                
                            $date = $dt->format('d/m/Y');
                            $time = $dt->format('h:i A');
                
                            echo $date, ' | ', $time;
                            ?>
                        </p>
                    </div>
                    <div class="col-lg-3 col-xs-6">
                        <p>
                            <b>
                                Expected Delivery on
                            </b>
                        </p>
                        <br>
                        <p>
                            7 - 15 days
                        </p>
                    </div>
                
                <?php
                    }
                }
                ?>
                </div>
                
                
                <h3>ORDER SUMMARY</h3>
                <hr>
                <table class="table">
                    <tbody>
                        <?php
                        $totalAmount = 0;
                        $payMode = '';
                        $status = '';

                        // get Products details SQL

                        $pListSQL = "SELECT * FROM orders INNER JOIN products ON orders.proId = products.proId WHERE orders.usrId = $usrId AND invoiceNo =  '$lastInvoiceNo'";

                        $pList = $conn->query($pListSQL);

                        if ($pList->num_rows > 0) {
                            while ($pItem = $pList->fetch_assoc()) {

                        ?>
                                <tr>
                                    <td>
                                        <?php $getProImg = "SELECT * FROM productimages WHERE proId=" . $pItem['proId'] . " LIMIT 1";
                                        $imgres = $conn->query($getProImg);
                                        if ($imgres->num_rows > 0) {
                                            while ($irow = $imgres->fetch_assoc()) {
                                                echo '
                                                            <img src="admin/' . $irow['proImgUrl'] . '" alt="' . $pItem['proTitle'] . '" class="img-responsive">
                                                        ';
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td style="text-transform:capitalize;text-align:left">
                                        <p><b><?php echo $pItem['proTitle']; ?>
                                                <?php
                                                if ($pItem['proWgtVal'] != 0) {
                                                    echo ' - ' . $pItem['proWgtVal'] . ' ';
                                                }
                                                echo $pItem['proWgtUnt'];
                                                ?>
                                            </b></p>
                                        <br>
                                        <p>
                                            ₹ <?php echo $pItem['amount']; ?>
                                        </p>
                                        <br>
                                        <p>
                                            <b>Qty : </b><?php echo $pItem['qty'] . 'Pcs' ?>
                                        </p>
                                    </td>
                                </tr>

                        <?php
                                $totalAmount = $totalAmount + $pItem['amount'];
                                $payMode = $pItem['payType'];
                                $status = $pItem['ordStatus'];
                            }
                        } ?>
                    </tbody>
                </table>
                <hr>
                <table class="table">
                    <tbody>
                        <tr>
                            <td style="text-align: right;">
                                <p>
                                    <b>Amount : </b> <?php echo $totalAmount ?>
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <hr>
                <table class="table">
                    <tbody>
                        <tr>
                            <td>
                                <p>
                                    <b>Status : </b> <?php echo $status ?>
                                </p>
                            </td>
                            <td>
                                <p>
                                    <b>Payment Mode : </b> <?php echo $payMode ?>
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <hr>
                <h4 style="text-align: center;margin: 0!important;">Thank You ! Visit Again</h4>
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