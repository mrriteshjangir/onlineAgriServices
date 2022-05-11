<?php

$errList = array();

if (isset($_POST['trdSignup'])) {
    // Generate Treader Id
    $trdId = rand(1, 9) . round(microtime(true));

    $trdName = mysqli_real_escape_string($conn, $_POST['name']);
    $trdEmail = mysqli_real_escape_string($conn, $_POST['email']);
    $trdPass = mysqli_real_escape_string($conn, $_POST['pass']);
    $trdMobile = mysqli_real_escape_string($conn, $_POST['mobile']);

    $currentDate = date("Y-m-d H:i:s");
    $expDateUnix = strtotime("+2 days", strtotime($currentDate));
    $expDate = date("Y-m-d H:i:s", $expDateUnix);

    $errList = signupValid();
    $encPass = md5($trdPass);

    if (!count($errList)) {
        $fetch = "SELECT trdEmail,acStatus FROM treader_data WHERE trdEmail = '$trdEmail' AND acStatus = 'inactive'";
        $isAny = $conn->query($fetch);
        if ($isAny->num_rows < 1) {
            $token = md5($trdEmail) . rand(10, 9999);

            $sql = "INSERT INTO treader_data(trdId, trdName, trdEmail,trdMobile,trdPass, acStatus, trdToken, tokenExp, createdAt)VALUES($trdId, '$trdName','$trdEmail',$trdMobile,'$encPass', 'inactive', '$token','$expDate','$currentDate')";
            if ($conn->query($sql) === TRUE) {

                $urlAdd = 'onlineagriservices.in';

                if ($ip == '::1') {
                    $urlAdd = 'localhost/agri-services';
                }

                $link = "<a href='https://" . $urlAdd . "/components/verifyTreader.php?key=" . $token . "'>Click and Verify Email</a>";

                $subject = 'Verify your treader account';
                $mailBody = 'Click On This Link to Verify Email ' . $link . '';
                $mailBody .= '<br/><b>Note: </b> <ul><li> This link will expire after 2 Days </li><li> This link can be used only once</li></ul> ';

                $sent = smtp_mailer($trdEmail, $subject, $mailBody);

                if ($sent == TRUE) {

                    $_SESSION['note_type'] = 'success';
                    $_SESSION['note_text'] = ' Account verification link sent on <b>Email</b>. ';
                } else {
                    $_SESSION['note_type'] = 'error';
                    $_SESSION['note_text'] = ' Your email address is wrong. Check and try again. ';
                }
            } else {
                echo $conn->error;
                
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            }
        } else {

            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'You have already registered with us. Check Your email box and verify email.';
        }
    } else {
        echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#trdSignup").modal("show");
              });
            </script>';
    }
}
?>

<div class="modal fade" id="trdSignup" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-sub_agile">
                <div class="main-mailposi">
                    <span class="fa fa-envelope-o" aria-hidden="true"></span>
                </div>
                <div class="modal_body_left modal_body_left1">
                    <h3 class="agileinfo_sign">Sign Up as Trader</h3>
                    <p>
                        Come join the <?php echo $projectName ?>! Let's set up your Account.
                    </p>
                    <form action="" method="post" name="userSignup">
                        <div class="styled-input agile-styled-input-top">
                            <input type="text" placeholder="Name" name="name" required="">
                        </div>
                        <?php if (isset($errList['nameErr'])) {
                            echo "<span class='text-danger'>" . $errList['nameErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="email" placeholder="E-mail" name="email" required="">
                        </div>
                        <?php if (isset($errList['emailErr'])) {
                            echo "<span class='text-danger'>" . $errList['emailErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="number" placeholder="Mobile" name="mobile" minlength="10" maxlength="10" required="">
                        </div>

                        <?php if (isset($errList['mobileErr'])) {
                            echo "<span class='text-danger'>" . $errList['mobileErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="password" placeholder="Password" name="pass" id="password1" required="">
                        </div>
                        <?php if (isset($errList['passErr'])) {
                            echo "<span class='text-danger'>" . $errList['passErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="password" placeholder="Confirm Password" name="confPass" id="password2" required="">
                        </div>
                        <?php if (isset($errList['confPassErr'])) {
                            echo "<span class='text-danger'>" . $errList['confPassErr'] . "</span>";
                        } ?>
                        <input type="submit" name="trdSignup" value="Sign Up">
                    </form>
                </div>
            </div>
        </div>
        <!-- //Modal content-->
    </div>
</div>