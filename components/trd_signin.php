<style>
    .d-not {
        display: none;
    }

    #btn1,
    #btn2 {
        cursor: pointer;
    }

    #btn1:hover,
    #btn2:hover {
        color: blue;
    }

    #txt {
        color: orangered;
    }
</style>

<div class="modal fade" id="trdSignin" tabindex="-1" role="dialog">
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
                    <h3 class="agileinfo_sign">Sign In as Treader</h3>
                    <p>
                        Sign In now ! Don't have an account?
                        <a href="#" data-toggle="modal" data-dismiss="modal" data-target="#trdSignup">
                            Sign Up Now</a>
                    </p>
                    <form action="" method="post" name="userSignin">
                        <div class="styled-input agile-styled-input-top">
                            <input type="email" placeholder="Email address" name="email" required="">
                        </div>

                        <div class="styled-input">
                            <input type="password" placeholder="Password" name="pass" required="" id='pas'>
                        </div>

                        <div class="grid-container">
                            <div class="">
                                <p class="text-left m-0" id='txt'></p>
                            </div>
                            <div class="">
                                <p class="text-right m-0" id='btn1'>Show Password</p>
                                <p class="text-right d-not m-0" id='btn2'>Hide Password</p>
                            </div>
                        </div>

                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">
                                Remember Me
                            </label>
                        </div>

                        <input class="" type="submit" name="trdSignin" value="Sign In">
                    </form>
                    <!-- <p class="m-0">
                        <a href="components/forgetPassword.php">I forgot my password</a>
                    </p> -->
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
        <!-- //Modal content-->
    </div>
</div>

<script>
    var btn1 = document.getElementById('btn1');
    var btn2 = document.getElementById('btn2');
    var txt = document.getElementById('txt');
    var pas = document.getElementById('pas');

    btn1.addEventListener("click", function() {
        if (pas.value != '') {
            txt.innerHTML = pas.value;
            btn1.style.display = 'none';
            btn2.style.display = 'block';
        }
    });

    btn2.addEventListener("click", function() {
        if (pas.value != '') {
            txt.innerHTML = '';
            btn1.style.display = 'block';
            btn2.style.display = 'none';
        }
    });

    pas.addEventListener("keyup", function() {
        if (btn1.style.display == 'none') {
            txt.innerHTML = pas.value;
        }
    });
</script>