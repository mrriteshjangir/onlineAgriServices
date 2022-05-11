<style>
    .d-not {
        display: none;
    }

    #tbtn1,
    #tbtn2 {
        cursor: pointer;
    }

    #tbtn1:hover,
    #tbtn2:hover {
        color: blue;
    }

    #ttxt {
        color: orangered;
    }
</style>

<div class="modal fade" id="myModal1" tabindex="-1" role="dialog">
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
                    <h3 class="agileinfo_sign">Sign In </h3>
                    <p>
                        Sign In now ! Don't have an account?
                        <a href="#" data-toggle="modal" data-dismiss="modal" data-target="#myModal2">
                            Sign Up Now</a>
                    </p>
                    <form action="" method="post" name="userSignin">
                        <div class="styled-input agile-styled-input-top">
                            <input type="email" placeholder="Email address" name="email" required="">
                        </div>

                        <div class="styled-input">
                            <input type="password" placeholder="password" name="pass" required="" id='tpas'>
                        </div>

                        <div class="grid-container">
                            <div class="">
                                <p class="text-left m-0" id='ttxt'></p>
                            </div>
                            <div class="">
                                <p class="text-right m-0" id='tbtn1'>Show Password</p>
                                <p class="text-right d-not m-0" id='tbtn2'>Hide Password</p>
                            </div>
                        </div>

                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">
                                Remember Me
                            </label>
                        </div>

                        <input class="" type="submit" name="usrSignin" value="Sign In">
                    </form>
                    <p class="m-0">
                        <a href="components/forgettpassword.php">I forgot my password</a>
                    </p>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
        <!-- //Modal content-->
    </div>
</div>

<script>
    var tbtn1 = document.getElementById('tbtn1');
    var tbtn2 = document.getElementById('tbtn2');
    var ttxt = document.getElementById('ttxt');
    var tpas = document.getElementById('tpas');

    tbtn1.addEventListener("click", function() {
        if (tpas.value != '') {
            ttxt.innerHTML = tpas.value;
            tbtn1.style.display = 'none';
            tbtn2.style.display = 'block';
        }
    });

    tbtn2.addEventListener("click", function() {
        if (tpas.value != '') {
            ttxt.innerHTML = '';
            tbtn1.style.display = 'block';
            tbtn2.style.display = 'none';
        }
    });

    tpas.addEventListener("keyup", function() {
        if (tbtn1.style.display == 'none') {
            ttxt.innerHTML = tpas.value;
        }
    });
</script>