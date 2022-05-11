<?php
include('../../config.php');
include("../components/verifyUser.php");

$id = $_GET['q'];

if (isset($_GET['q'])) {

    $sqlq = "DELETE FROM subcategory WHERE catId=$id";
    
    $sql = "DELETE FROM category WHERE catId = $id";
    
    if ($conn->query($sql) === TRUE || $conn->query($sqlq) === TRUE) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = '<b>Note : </b> Category deleted successfully.';
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = '<b>Note : </b> Something went wrong.';
    }

    header('Location: '. $_SERVER['HTTP_REFERER']);
    die();
}
