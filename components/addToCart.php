<?php 
// add to cart
if (isset($_POST['addToCart'])) {
    //checks if user logged In on not i.e. 0 means user not logged in... for more info goto includes/style.php file
    if ($usrLoggedInId != 0) {
        $currentDate = date("Y-m-d H:i:s");
        $proId = $_POST['proId'];

        // Checks , If item already added at cart by user
        $itemAvl = mysqli_query($conn, "SELECT proId,usrId FROM cart WHERE proId = $proId AND usrId = $usrLoggedInId");
        if (mysqli_num_rows($itemAvl) > 0) {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = '<strong>Note ! </strong> Product Already in Cart.';
        } else {
            //will add new item at cart with initial quantity value is 1
            $addNew = "INSERT INTO cart (usrId,proId,qty,createdAt) VALUES ($usrLoggedInId,$proId,1,'$currentDate')";
            if ($conn->query($addNew) === TRUE) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = '<strong>Success ! </strong> Added to cart.';
            } else {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = '<strong>Note ! </strong> Something went wrong.';
            }
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = '<strong>Note ! </strong> Please login to make order.';
    }
}