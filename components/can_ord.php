<?php
require_once("../config.php");

$i = $_REQUEST['i'];

$sql = "UPDATE orders SET ordStatus = 'Cancelled' WHERE invoiceNo = '$i'";

if (mysqli_query($conn, $sql) === TRUE) {
    $_SESSION['note_type'] = "success";
    $_SESSION['note_text'] = "<strong>Success! </strong> Order cancelled successfully.";

    header("Location: ../profile.php#menu2");
    exit();
} else {
    $_SESSION['note_type'] = "danger";
    $_SESSION['note_text'] = "Something went wrong.";

    header("Location: ../profile.php#menu2");
    exit();
}
