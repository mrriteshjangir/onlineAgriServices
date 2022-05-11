<?php
include('../../config.php');
include("../components/verifyUser.php");

$id = $_GET['q'];
$file = $_GET['f'];

if (isset($_GET['q']) && isset($_GET['f'])) {

  $sql = "DELETE FROM productimages WHERE proImgId=$id";
  if ($conn->query($sql) === TRUE) {

    unlink('../'.$file);

    $_SESSION['note_type'] = 'success';
    $_SESSION['note_text'] = '<b>Note : </b> Product Image deleted successfully.';

  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = '<b>Note : </b> Something went wrong.';
  }

  header('Location: '. $_SERVER['HTTP_REFERER']);
  die();
}
