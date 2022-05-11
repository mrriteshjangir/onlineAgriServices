<?php
require_once('../config.php');

$thisPage = 'Message Box';

// Generate Message Id
$msgId = chr(rand(66, 89)). rand(1, 9) . round(microtime(true));

// Get Form Data
$sendFrom = mysqli_real_escape_string($conn, $_POST['from']);
$sendTo = mysqli_real_escape_string($conn, $_POST['to']);
$msgBody = mysqli_real_escape_string($conn, $_POST['body']);

$sendBy = mysqli_real_escape_string($conn, $_POST['sendBy']);
$chatBoxId = mysqli_real_escape_string($conn, $_POST['chatBoxId']);

if (isset($_POST['send'])) {
    if ($sendTo != '' || $sendFrom != '' || $msgBody != '') {
        $sql = "INSERT INTO message_box (msgId, sendFrom, sendTo, msgBody, sentAt)VALUES('$msgId', $sendFrom, $sendTo, '$msgBody',now())";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Message sent successfully. ';

            if($sendBy == 'trd'){
                header('Location: ../treaderProfile.php?chat='.$chatBoxId.'#menu2');
                die();
            } elseif($sendBy == 'usr'){
                header('Location: ../profile.php?chat='.$chatBoxId.'#menu4');
                die();
            }
            
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            if($sendBy == 'trd'){
                header('Location: ../treaderProfile.php?chat='.$chatBoxId.'#menu2');
                die();
            } elseif($sendBy == 'usr'){
                header('Location: ../profile.php?chat='.$chatBoxId.'#menu4');
                die();
            }
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Some input fields are empty.';

        if($sendBy == 'trd'){
            header('Location: ../treaderProfile.php#menu2');
            die();
        } elseif($sendBy == 'usr'){
            header('Location: ../profile.php?chat='.$chatBoxId.'#menu4');
            die();
        }

    }
} else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'Bad Way.';

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    die();
}
