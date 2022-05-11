<?php
if (!isset($_COOKIE['admInfo'])) {
    if (!isset($_SESSION['admInfo'])) {

        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = '<b>Note : </b> You are not logged in.';

        header("Location: login.php");
        exit();
    }
}
