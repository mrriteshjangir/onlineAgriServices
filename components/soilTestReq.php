<?php
require_once("../config.php");

$aId = $_POST['aId'];

//create invoice No
$stNo = chr(rand(66, 89)) . chr(rand(66, 89)) . $usrId . rand(00, 11) . round(microtime(true));


if ($aId && $usrLoggedInId) {
    $sql = "INSERT INTO soil_testing (stNo,usrId,aId,stStatus,createdAt)VALUES('$stNo',$usrLoggedInId,$aId,0,now())";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = 'Soil test request rised successfully. ';

        header("Location: ../profile.php#menu3");
        exit();
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

        header("Location: ../profile.php#menu3");
        exit();
    }
}
