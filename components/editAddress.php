<div class="modal fade" id="editAddress<?php echo $adressItem['aId'] ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 style="display: inline;">Edit Address</h4> <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-sub_agile">

                <form action="" method="post">
                    <div class="contact agileits">
                        <div class="contact-agileinfo">

                            <div class="">
                                <input type="text" name="aName" placeholder="Full Name" value="<?php echo $adressItem['aName'] ?>" required="">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Mobile Number" name="aMobile" value="<?php echo $adressItem['aMobile'] ?>" required="" pattern="\d*"  maxlength="10" minlength="10">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Colony" name="aColony" value="<?php echo $adressItem['aColony'] ?>" required="">
                            </div>

                            <div class="">
                                <input type="text" placeholder="Area" name="aArea" value="<?php echo $adressItem['aArea'] ?>" required="">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Landmark" name="aLandmark" value="<?php echo $adressItem['aLandmark'] ?>" required="">
                            </div>

                            <div class="">
                                <input type="text" placeholder="Town/City" name="aCity" value="<?php echo $adressItem['aCity'] ?>" required="">
                            </div>
                            <div class="">
                                <input type="text" placeholder="Pincode" name="aPincode" value="<?php echo $adressItem['aPincode'] ?>" required="" pattern="\d*" minlength="6" maxlength="6">
                            </div>
                            <div class="">
                                <input type="text" placeholder="State" name="aState" value="<?php echo $adressItem['aState'] ?>" required="">
                            </div>
                            <div class="">
                                <select class="form-control" type="text" name="aType">
                                    <option value="none">Select Address type</option>
                                    <option value="office" <?php if($adressItem['aType'] == 'office'){echo "selected";} ?>>Office</option>
                                    <option value="home" <?php if($adressItem['aType'] == 'home'){echo "selected";} ?>>Home</option>
                                    <option value="commercial" <?php if($adressItem['aType'] == 'commercial'){echo "selected";} ?>>Commercial</option>
                                </select>
                            </div>
                            
                            <input type="hidden"  name="aId" value="<?php echo $adressItem['aId'] ?>">

                            <button class="submit check_out" type="submit" name="editAddress">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>