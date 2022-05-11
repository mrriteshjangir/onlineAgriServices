<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- End plugin css for this page -->
<link rel="shortcut icon" href="dist/images/logo.png" />
<title><?php echo $thisPage; ?> | OAS</title>
<!--//tags -->
<link href="dist/css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="dist/css/style.css" rel="stylesheet" type="text/css" media="all" />
<link href="dist/css/font-awesome.css" rel="stylesheet">
<!--pop-up-box-->
<link href="dist/css/popuo-box.css" rel="stylesheet" type="text/css" media="all" />
<!--//pop-up-box-->
<!-- price range -->
<link rel="stylesheet" type="text/css" href="dist/css/jquery-ui1.css">
<!-- fonts -->
<!-- flexslider -->
<link rel="stylesheet" href="dist/css/flexslider.css" type="text/css" media="screen" />
<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800" rel="stylesheet">
<link href="dist/css/myCustom.css" rel="stylesheet" type="text/css" media="all" />
<script>
    addEventListener("load", function() {
        setTimeout(hideURLbar, 0);
    }, false);

    function hideURLbar() {
        window.scrollTo(0, 1);
    }

    window.onload = () => {
        let bannerNode = document.querySelector('[alt="www.000webhost.com"]').parentNode.parentNode;
        bannerNode.parentNode.removeChild(bannerNode);
    }
</script>

<!-- Toastr -->
<link rel="stylesheet" href="admin/plugins/toastr/toastr.min.css">

<?php
include('./components/formValidation.php');
// Smtp Mailer
include('./mail/index.php');
?>
<script src="https://code.jquery.com/jquery-3.6.0.slim.min.js" integrity="sha256-u7e5khyithlIdTpu22PHhENmPcRdFiHRjhAuHcs05RI=" crossorigin="anonymous"></script>

<style>
    .ml-2 {
        margin-left: 1rem !important;
    }

    .mt-2 {
        margin-top: 1rem !important;
    }

    .pro-menu {
        display: grid;
        grid-template-columns: repeat(4, minmax(25%, 25%));
        justify-content: space-between;
    }

    .pro-menu-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(49%, 49%));
        justify-content: space-between;
        grid-column-gap: 2%;
    }

    .pro-menu-2 li,
    .pro-menu {
        margin: 0 !important;
    }
</style>