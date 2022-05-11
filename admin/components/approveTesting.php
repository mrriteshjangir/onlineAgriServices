<?php
    require_once("../../config.php");
    
    $stNo=$_REQUEST['stNo'];
    
    if($stNo)
    {
        $sql = "UPDATE soil_testing SET stStatus=1 WHERE stNo = '$stNo'";
    
        if (mysqli_query($conn, $sql)===TRUE) 
        {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Request is marked as under testing.';

            header("Location: ../soilTest.php");
            exit();
        }
    }
    else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = '<b>Note : </b> Something went wrong.';

        header("Location: ../soilTest.php");
        exit(); 
    }
?>