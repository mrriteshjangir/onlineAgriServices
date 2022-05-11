<?php
include('../../config.php');
include("../components/verifyUser.php");

$id = $_GET['q'];

if (isset($_GET['q'])) {

    $sqli = "SELECT * FROM productimages WHERE proId=$id";
    $result = $conn->query($sqli);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            unlink('../' . $row['proImgUrl']);
        }
    }

    $sql="DELETE t1,t2 FROM productimages AS t1 INNER JOIN products AS t2 ON t1.proId = t2.proId WHERE t2.proId = $id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = '<b>Note : </b> Product deleted successfully.';
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = '<b>Note : </b> Something went wrong.';
    }

    header('Location: '. $_SERVER['HTTP_REFERER']);
    die();
}
