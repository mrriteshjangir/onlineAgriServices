<!-- top-header -->
<div class="header-most-top">
    <p style="padding: 0; margin:0">
        <marquee style="padding: 0;margin:0"> Welcome at Online Agri Services </marquee>
    </p>
</div>
<!-- //top-header -->
<!-- header-bot-->
<div class="header-bot">
    <div class="header-bot_inner_wthreeinfo_header_mid">
        <!-- header-bot-->
        <div class="col-md-4 logo_agile">
            <h1>
                <a href="index.php">
                    <span>A</span>gri
                    <span>S</span>ervices
                    <img src="dist/images/logo.png" alt=" ">
                </a>
            </h1>
        </div>
        <!-- header-bot -->
        <div class="col-md-8 header">
            <!-- header lists -->
            <ul class="text-center">
            <?php
                echo isset($_COOKIE['myCityName']) ? '
                <li>
                    <a href="#" data-toggle="modal" data-target="#myModalWedth">
                        <span class="fa fa-cloud" aria-hidden="true"></span>
                        Weather
                    </a>
                </li>'
                :
                '<li onclick="window.location.reload();" style="cursor: pointer;">
                    <span class="fa fa-cloud" aria-hidden="true"></span>
                    Weather
                </li>';

                
                echo isset($_COOKIE['usrInfo']) || isset($_SESSION['usrInfo'])
                    ? '
                    <li>
                    <a href="profile.php" >
                        <span class="fa fa-user" aria-hidden="true"></span> 
                         Profile 
                    </a>
                    </li>
                    <li style="border:none">
                        <a href="components/logout.php">
                            <span class="fa fa-sign-out" aria-hidden="true"></span>
                            Logout
                        </a>
                    </li>
                '
                    :
                    '
                    <li>
                    <a href="#" data-toggle="modal" data-target="#myModal1">
                        <span class="fa fa-unlock-alt" aria-hidden="true"></span> 
                        Sign In 
                    </a>
                    </li>
                    <li style="border:none">
                        <a href="#" data-toggle="modal" data-target="#myModal2">
                            <span class="fa fa-pencil-square-o" aria-hidden="true"></span>
                            Sign Up
                        </a>
                    </li>
                ';
                ?>

                <li style="border:none"></li>
            </ul>
            <!-- //header lists -->
            <!-- search -->
            <?php include('components/search.php'); ?>
            <!-- //search -->
            <!-- cart details -->
            <div class="top_nav_right">
                <div class="wthreecartaits wthreecartaits2 cart cart box_1">
                    <a title="Your cart" href="checkout.php" style="text-decoration: none;">
                        <i class="fa fa-cart-arrow-down fa-2x" aria-hidden="true" style="color: red;"></i>
                    </a>
                    <?php
                    if ($usrLoggedInId != 0) {
                        $itemAvl = mysqli_query($conn, "SELECT usrId FROM cart WHERE usrId = $usrLoggedInId");
                        if (mysqli_num_rows($itemAvl) > 0) {
                            echo '
                                        <sub style="background:blue;padding:1px 6px;border-radius:10px;color:white">
                                            ' . mysqli_num_rows($itemAvl) . '
                                        </sub>';
                        }
                    }
                    ?>
                </div>

            </div>
            <!-- //cart details -->
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<!-- Weather Model -->
<?php include('components/weatherReport.php'); ?>
<!-- signin Model -->
<?php include('components/signin.php'); ?>
<!-- //signin Model -->
<!-- signup Model -->
<?php include('components/signup.php'); ?>
<!-- //signup Model -->

<!-- signup Model -->
<?php include('components/trd_signin.php'); ?>
<?php include('components/trd_signup.php'); ?>
<!-- //signup Model -->

<!-- //header-bot -->
<!-- navigation -->
<div class="ban-top">
    <div class="container">
        <div class="agileits-navi_search">
            <form action="products.php" method="post">
                <select id="agileinfo-nav_search" name="category" onchange='this.form.submit()' required="">
                    <option value="" selected disabled>All Categories</option>
                    <?php
                    $sql = "SELECT * FROM category ORDER BY catTitle";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '
                            
                    <option value="' . $row['catId'] . '*' . $row['catTitle'] . '"> ' . $row['catTitle'] . ' </option>
                    ';
                        }
                    }
                    ?>
                </select>
            </form>
        </div>
        <div class="top_nav_left">
            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse menu--shylock" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav menu__list">
                            <li <?php if ($thisPage == 'Home') {
                                    echo 'class="active"';
                                } ?>>
                                <a class="nav-stylehead" href="index.php">Home
                                    <span class="sr-only">(current)</span>
                                </a>
                            </li>

                            <li <?php if ($thisPage == 'Products' || $thisPageTitle == 'details') {
                                    echo 'class="active"';
                                } ?>>
                                <a class="nav-stylehead" href="products.php">Products</a>
                                <span class="sr-only">(current)</span>
                            </li>


                            <li <?php if ($thisPage == 'Schemes' || $thisPageTitle == 'schDetails') {
                                    echo 'class="active"';
                                } ?>>
                                <a class="nav-stylehead" href="schemes.php">Schemes</a>
                            </li>

                            <li <?php if ($thisPage == '7/12') {
                                    echo 'class="active"';
                                } ?>>
                                <a class="nav-stylehead" href="7-12.php">7/12</a>
                            </li>

                            <li class="dropdown <?php if ($thisPage == 'About Us' || $thisPage == 'Contact Us') {
                                                    echo ' active';
                                                } ?>">
                                <a class="nav-stylehead dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="true">Info
                                    <b class="caret"></b>
                                </a>
                                <ul class="dropdown-menu agile_short_dropdown">
                                    <li>
                                        <a href="aboutUs.php">About</a>
                                    </li>
                                    <li>
                                        <a href="contactUs.php">Contact</a>
                                    </li>
                                </ul>
                            </li>

                            <li class="dropdown actie">
                                <a class="nav-stylehead dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="true">Treader
                                    <b class="caret"></b>
                                </a>
                                <ul class="dropdown-menu agile_short_dropdown">
                                    <?php echo isset($_COOKIE['trdInfo']) || isset($_SESSION['trdInfo']) ? '
                                    <li>
                                        <a href="treaderProfile.php">
                                            Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a href="components/trdLogout.php">
                                            Logout
                                        </a>
                                    </li>'
                                        :
                                        '
                                    <li>
                                        <a href="#" data-toggle="modal" data-dismiss="modal" data-target="#trdSignin">
                                            Login
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" data-toggle="modal" data-dismiss="modal" data-target="#trdSignup">
                                            Registration
                                        </a>
                                    </li>';
                                    ?>
                                </ul>
                            </li>

                            <!-- Language change -->
                            <?php include('includes/googleLang.php'); ?>

                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- //navigation -->