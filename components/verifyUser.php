<?php
if (!isset($_COOKIE['usrInfo'])) {
    if (!isset($_SESSION['usrInfo'])) {

        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = '<b>Note : </b> You are not logged in.';

        header("Location: index.php");
        exit();
    }
}
