<div class="modal fade" id="newAddress" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 style="display: inline;">Add a new Address</h4> <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-sub_agile">

                <form action="" method="post">
                    <div class="contact agileits">
                        <div class="contact-agileinfo">

                            <div class="">
                                <input type="text" name="aName" placeholder="Full Name" required="">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Mobile Number" name="aMobile" required="" pattern="\d*"  maxlength="10" minlength="10">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Colony" name="aColony" required="">
                            </div>

                            <div class="">
                                <input type="text" placeholder="Area" name="aArea" required="">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Landmark" name="aLandmark" required="">
                            </div>

                            <div class="">
                                <input type="text" placeholder="Town/City" name="aCity" required="">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Pincode" name="aPincode" required="" pattern="\d*" minlength="6" maxlength="6">
                            </div>
                            <div class="">
                                <input type="text" placeholder="State" name="aState" required="">
                            </div>
                            <div class="">
                                <select class="form-control" type="text" name="aType">
                                    <option value="none">Select Address type</option>
                                    <option value="office">Office</option>
                                    <option value="home">Home</option>
                                    <option value="commercial">Commercial</option>
                                </select>
                            </div>

                            <button class="submit check_out" type="submit" name="addAddress">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>