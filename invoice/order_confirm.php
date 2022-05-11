<?php
    
    include("../config.php");
    $invoice_id=$_REQUEST['i'];

    $sql = "UPDATE orders SET ordStatus='Confirmed', updatedAt=now() WHERE invoiceNo='".$invoice_id."'";

    if ($conn->query($sql) === TRUE)
    {
        echo "<script>window.location='../admin/confirmedOrders.php';</script>";
    } 
    else 
    {
       echo"<script>alert('Error ! Something wnent wrong !');</script>"; 
    }
?>