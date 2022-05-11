<?php
    require_once("../config.php");
    
    $qty=$_REQUEST['qty']+1;
    
    $cartId=$_REQUEST['cartId'];
    
    if($qty<100)
    {
        $sql = "UPDATE cart SET qty='".$qty."' WHERE cartId = $cartId";
    
        if (mysqli_query($conn, $sql)===TRUE) 
        {
            header("Location: ../checkout.php");
            exit();
        }
    }
    else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = '<b>Note : </b> Quantity can not be more than 100.';

        header("Location: ../checkout.php");
        exit(); 
    }
?>