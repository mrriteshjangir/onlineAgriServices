<?php

$status = -1;

$rand = 0000;

$temp = explode(".", $_FILES['myFile']['name']);

$newFileName = $fileInit . round(microtime(true)) . "-" . $rand++ . "." . end($temp);

$path = $dir . $newFileName;

$ext = pathinfo($_FILES['myFile']['name'], PATHINFO_EXTENSION);

if ($_FILES['myFile']['size'] == NULL) {
    $status = 0;
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = "Brand Logo is mandatory";

} else if ($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'svg') {
    if (!file_exists($path)) {
        if ($_FILES['myFile']['size'] < !500000) {
            $status = 0;
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = "The limit file is exiced.The allowed size is 500 KB.";
        }
    } else {
        $status = 0;
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = "This file is already uploaded.";
    }
} else {
    $status = 0;
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = "<b> " . strtoupper($ext) . " </b> file type is not allowed here.";
}
