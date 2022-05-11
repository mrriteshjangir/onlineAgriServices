<?php
    require_once('../config.php');

    unset($_SESSION['trdInfo']);

    if (isset($_COOKIE['trdInfo'])) {
        setcookie('trdInfo', null, -1, '/onlineAgriServices');
        if (isset($_COOKIE['trdInfo'])) {
            setcookie('trdInfo', null, -1, '/');
        }
    }
    
    $_SESSION['note_type']='success';
    $_SESSION['note_text']='Logged out successfully.';

    header('Location: ../');
    die();
?>