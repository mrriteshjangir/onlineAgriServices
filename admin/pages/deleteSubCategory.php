<?php
include('../../config.php');
include("../components/verifyUser.php");
$id = $_GET['q'];

if (isset($_GET['q'])) {

  $sql = "DELETE FROM subcategory WHERE scatId=$id";
  if ($conn->query($sql) === TRUE) {
    $_SESSION['note_type'] = 'success';
    $_SESSION['note_text'] = '<b>Note : </b> Sub Category deleted successfully.';
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = '<b>Note : </b> Something went wrong.';
  }

  header('Location: '. $_SERVER['HTTP_REFERER']);
  die();
}
