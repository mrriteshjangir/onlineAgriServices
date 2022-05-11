<?php
    include('../../config.php');

    unset($_SESSION['admInfo']);

    if (isset($_COOKIE['admInfo'])) {
        setcookie('admInfo', null, -1, '/onlineAgriServices/admin');
        if (isset($_COOKIE['admInfo'])) {
            setcookie('admInfo', null, -1, '/admin');
        }
    }
    

    $_SESSION['note_type']='success';
    $_SESSION['note_text']='Logged out successfully.';

    echo "<script> window.location='../login.php'; </script>";
?>