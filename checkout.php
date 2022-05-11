<?php
require_once('./config.php');

require_once('./components/verifyUser.php');

$thisPage = 'Checkout';

if (isset($_COOKIE['usrInfo'])) {
    $usrId = $_COOKIE['usrInfo'];
} else {
    $usrId = $_SESSION['usrInfo']['usrId'];
}

// Get All Products SQL

$cartListSQL = "SELECT * FROM cart INNER JOIN products ON cart.proId = products.proId WHERE cart.usrId = $usrId ORDER BY cart.proId ASC";

$cartList = $conn->query($cartListSQL);

// Sr No

$sr = 0;

// total Bill

$totalBill = 0;

// delete art item by Id

if (isset($_GET["del"])) {
    $cartId = $_GET["del"];

    $sql = "DELETE FROM cart WHERE cartId=$cartId";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = "success";
        $_SESSION['note_text'] = "<strong>Success! </strong> Product Deleted successfully.";

        header("Location: checkout.php");
        exit();
    } else {
        $_SESSION['note_type'] = "danger";
        $_SESSION['note_text'] = "<strong>Product Not Deleted. Something went wrong.";

        header("Location: checkout.php");
        exit();
    }
}

// get all adress
$adressListSQL = "SELECT * FROM adressbook WHERE usrId=$usrId ORDER BY adressbook.aId ASC";

$adressList = $conn->query($adressListSQL);


// Order making Code
if (isset($_POST['orderIt'])) {
    //ccheck order
    $orderd = 0;

    //create invoice No
    $invoiceNo = chr(rand(66, 89)) . chr(rand(66, 89)) . $usrId . rand(0000, 1111) . round(microtime(true));

    // currunt time
    $currentDate = date("Y-m-d H:i:s");

    // order status
    $ordStatus = 'Placed';

    //adress id
    $payType = $_POST['pTyp'];

    if (isset($_POST['aId'])) {
        //adress id
        $aId = $_POST['aId'];

        if ($cartList->num_rows > 0) {
            while ($cartItem = $cartList->fetch_assoc()) {
                // amount of item
                $amount = $cartItem['qty'] * $cartItem['proPrice'];

                $orderListSQL = "INSERT INTO orders (usrId,invoiceNo,proId,aId,qty,amount,payType,ordStatus,createdAt)
                VALUES ('$usrId','$invoiceNo','" . $cartItem['proId'] . "','$aId','" . $cartItem['qty'] . "','$amount','$payType','$ordStatus','$currentDate')";

                if ($conn->query($orderListSQL) === TRUE) {
                    $orderd = 1;

                    $_SESSION['note_type'] = "success";
                    $_SESSION['note_text'] = "<strong>Success! </strong> Order placed successfully.";
                } else {
                    $_SESSION['note_type'] = "danger";
                    $_SESSION['note_text'] = "<strong>Error! </strong> Something went wrong.";

                    header("Location: checkout.php");
                    exit();
                }
            }
        }
    } else {
        $_SESSION['note_type'] = "danger";
        $_SESSION['note_text'] = "Please add new adresss.";

        echo "<script>alert('Please add new adresss.');</script>";
    }

    if ($orderd == 1) {
        mysqli_query($conn, "DELETE FROM cart WHERE usrId = $usrId");

        header("Location: success.php");
        exit();
    }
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

    <!-- Main Page Code Starts -->

    <!-- Start Banner-2 -->
    <?php include('components/banner-2.php'); ?>
    <!-- Banner-2 End -->
    <form action="" method="POST">
        <!-- checkout page -->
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
                <?php
                        if ($cartList->num_rows > 0) {
                    ?>
                <div class="checkout-right">
                    <h4>Your shopping cart contains:
                        <span><?php echo $cartList->num_rows; ?> Products</span>
                    </h4>
                    <div class="table-responsive">
                        <table class="timetable_sub">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Quality</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    while ($cartItem = $cartList->fetch_assoc()) {
                                        ++$sr;
                                ?>
                                        <tr class="<?php echo "rem" . $sr; ?>">
                                            <td class="invert"><?php echo $sr; ?></td>
                                            <td class="invert-image">
                                                <a href="details.php?q=<?php echo $cartItem['proTitle']; ?>">
                                                    <?php $getProImg = "SELECT * FROM productimages WHERE proId=" . $cartItem['proId'] . " LIMIT 1";
                                                    $imgres = $conn->query($getProImg);
                                                    if ($imgres->num_rows > 0) {
                                                        while ($irow = $imgres->fetch_assoc()) {
                                                            echo '
                                                            <img src="admin/' . $irow['proImgUrl'] . '" alt="' . $cartItem['proTitle'] . '" class="img-responsive">
                                                        ';
                                                        }
                                                    }
                                                    ?>

                                                </a>
                                            </td>
                                            <td class="invert">
                                                <div class="quantity">
                                                    <div class="quantity-select">
                                                        <a class="entry value-minus" href='components/qty_dec_script.php?qty=<?php echo $cartItem['qty'] ?> & cartId=<?php echo $cartItem['cartId'] ?>'>&nbsp;</a>
                                                        <div class="entry value">
                                                            <span><?php echo $cartItem['qty']; ?></span>
                                                        </div>
                                                        <a class="entry value-plus active" href='components/qty_inc_script.php?qty=<?php echo $cartItem['qty'] ?> & cartId=<?php echo $cartItem['cartId'] ?>'>&nbsp;</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="invert"><?php echo $cartItem['proTitle']; ?></td>
                                            <td class="invert">₹ <?php echo $cartItem['proPrice']; ?></td>
                                            <td class="invert" style="color: green!important;">₹ <?php echo $cartItem['proPrice'] * $cartItem['qty']; ?></td>
                                            <td class="invert">
                                                <a href='?del=<?php echo $cartItem['cartId']; ?>' onclick='return confirm("Do you want to Remove this Product?");'>
                                                    <span class="fa fa-trash fa-lg" style="color: red;cursor:pointer" title="Remove <?php echo $cartItem['proTitle']; ?> from cart."></span>
                                                </a>

                                            </td>
                                        </tr>
                                <?php
                                        $totalBill = $totalBill + ($cartItem['proPrice'] * $cartItem['qty']);
                                    }
                                ?>
                            </tbody>
                            <thead>
                                <tr>
                                    <th colspan="5" style="text-align: right;padding:0 10px 0 0">Total Bill </th>
                                    <th>₹ <?php echo $totalBill; ?></th>
                                    <th><span class="fa fa-money fa-lg"></span></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

                <?php
                $s = 0;
                if ($adressList->num_rows > 0) {
                ?>
                    <div class="checkout-left">
                        <div class="address_form_agile">
                            <h4>Select delivery address</h4>
                            <div class="section group">
                                <div class="box">
                                    <div class="box_content">
                                        <?php
                                        while ($adressItem = $adressList->fetch_assoc()) {
                                            ++$s;
                                        ?>
                                            <div class="col-md-4 col-sm-6" style="text-transform:capitalize">

                                                <address style="padding-left: 15px!important;">
                                                    <?php
                                                    echo '<b>' . $adressItem['aName'] . '</b>, <a href="tel:' . $adressItem['aMobile'] . '" style="text-decoration:none">' . $adressItem['aMobile'] . '</a>, <br>' . $adressItem['aColony'] . ' , ' . $adressItem['aArea'] . ', <br>' . $adressItem['aCity'] . ' - ' . $adressItem['aPincode'] . ', ' . $adressItem['aState'] . ' . <br> <b>Address Type : </b>' . $adressItem['aType'] . '.<br><b>Landmark : </b>' . $adressItem['aLandmark'];
                                                    ?>
                                                </address>

                                                <div style="background-color: skyblue;border-radius:0 0 5px 5px">
                                                    <label style="padding-left: 10px!important;">
                                                        <input type="radio" value="<?php echo $adressItem['aId']; ?>" name="aId" required="" <?php if ($s == 1) {
                                                                                                                                                    echo 'checked';
                                                                                                                                                } ?>>
                                                        <i></i>Select this address</label>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>


            <div class="container">
                <div class="checkout-left">
                    <div class="address_form_agile">
                        <div>
                            <a href="#" data-toggle="modal" data-target="#newAddress" style="text-decoration: none;display: block;">
                                <span class="fa fa-plus" aria-hidden="true"></span> Add Address
                            </a>
                        </div>

                        <br /><br />

                        <h4>Select Payment Method</h4>
                        <div class="swit-radio">
                            <div class="check_box_one">
                                <div class="radio_one">
                                    <label>
                                        <input type="radio" name="pTyp" value="COD" checked="">
                                        <i></i>Cash on delivery.</label>
                                </div>

                                <div class="radio_one">
                                    <label>
                                        <input type="radio" name="pTyp" value="online" disabled>
                                        <i></i>Online.</label>
                                </div>
                            </div>
                            <p>Note : Currently online payment not available.</p>
                        </div>

                        <div class="checkout-right-basket">
                            <button class="bt btn-success" type="submit" name="orderIt" onclick="return confirm('Do you want to place this Order?');"> Place Order
                                <span class="fa fa-thumbs-o-up" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                    <div class="clearfix"> </div>
                </div>
            </div>
            <?php }
            else {
                echo '
                <div class="checkout-right">
                    <h4 style="text-align:center">Your shopping cart is
                        <span>Empty</span>
                    </h4>
                    <div style="text-align:center">
                        <img class="cart-empty" src="dist/images/cart-empty.png" alt="Cart Empty"/>
                    </div>
                </div>';
            } ?>
        </div>
    </form>
    <!-- //checkout page -->

    <!-- Add New Address -->
    <?php include("./components/addAddress.php"); ?>
    <!-- End New Address -->

    <!-- Main Page Code Ends -->

    <!-- Start JS Scripts -->
    <?php include('components/footer.php'); ?>
    <!-- End Js Scripts -->
    <!-- Start Footer -->
    <?php include('includes/script.php'); ?>
    <!-- End Footer -->
</body>

</html>