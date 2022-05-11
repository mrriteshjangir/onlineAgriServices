<?php
require_once('./config.php');

require_once('./components/verifyUser.php');

$thisPage = 'Profile';

// delete address by Id

if (isset($_GET["delA"])) {
	$aId = $_GET["delA"];

	$sql = "DELETE FROM adressbook WHERE aId = $aId";

	if ($conn->query($sql) === TRUE) {
		$_SESSION['note_type'] = "success";
		$_SESSION['note_text'] = "<strong>Success! </strong> Adress Removed successfully.";

		header("Location: profile.php");
		exit();
	} else {
		$_SESSION['note_type'] = "danger";
		$_SESSION['note_text'] = "Address Not Deleted. Something went wrong.";

		header("Location: profile.php");
		exit();
	}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<!-- CSS Styles -->
	<?php include('includes/style.php'); ?>
	<!-- End CSS Styles -->

	<style>
		.section_room_pay select {
			width: 100%;
			background: none;
		}
	</style>
</head>

<body>

	<!-- Start Header -->
	<?php include('components/header.php'); ?>
	<!-- End Header -->

	<!-- Start Banner-2 -->
	<?php include('components/banner-2.php'); ?>
	<!-- Banner-2 End -->

	<!-- PHP Code For Update -->
	<?php
	$errList = array();

	if (isset($_POST['updateAc'])) {
		$usrName = mysqli_real_escape_string($conn, $_POST['name']);
		$usrEmail = mysqli_real_escape_string($conn, $_POST['email']);
		$usrMobile = mysqli_real_escape_string($conn, $_POST['mobile']);

		$usrFarmer = 0;

		if (isset($_POST['markMe'])) {
			$usrFarmer = 1;
		} else {
			$usrFarmer = 0;
		}

		$dbPass = mysqli_real_escape_string($conn, $_POST['dbPass']);
		$formPass = mysqli_real_escape_string($conn, $_POST['formPass']);

		$currentDate = date("Y-m-d H:i:s");

		$errList = updateAcValid();

		if ($dbPass == md5($formPass)) {
			if (!count($errList)) {

				$fetch = "SELECT usrEmail,acStatus FROM user_data WHERE usrEmail = '$usrEmail' AND acStatus = 'active'";

				$isAny = $conn->query($fetch);

				if ($isAny->num_rows < 2) {

					$sql = "UPDATE user_data SET usrName = '$usrName', usrEmail = '$usrEmail', usrMobile = $usrMobile,usrFarmer = $usrFarmer, updatedAt = '$currentDate' WHERE usrId = $usrLoggedInId";

					if ($conn->query($sql) === TRUE) {
						$_SESSION['note_type'] = 'success';
						$_SESSION['note_text'] = ' Account information updated. ';
					} else {
						$_SESSION['note_type'] = 'error';
						$_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
					}
				} else {

					$_SESSION['note_type'] = 'error';
					$_SESSION['note_text'] = 'This mail already registered with us.';
				}
			} else {

				$_SESSION['note_type'] = 'error';
				$_SESSION['note_text'] = 'Password is wrong.';
			}
		}
	}
	?>
	<!-- End Update code -->



	<!-- Main Page Code Starts -->
	<div class="privacy">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l"><?php echo $thisPage; ?>
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
			<div class="checkout-right">
				<!--Horizontal Tab-->
				<div id="menu">
					<ul class="resp-tabs-list hor_1 pro-menu">
						<li>Account</li>
						<li>Orders History</li>
						<li>Soil Test</li>
						<li>Traders</li>
					</ul>
					<div class="resp-tabs-container hor_1">

						<div>
							<form action="" method="post" class="creditly-card-form agileinfo_form">
								<div class="creditly-wrapper wthree, w3_agileits_wrapper">
									<div class="credit-card-wrapper">
										<div class="first-row form-group">
											<?php
											$fetchAc = "SELECT * FROM user_data WHERE usrId = $usrLoggedInId";
											$resAc = $conn->query($fetchAc);
											if ($resAc->num_rows > 0) {
												while ($Ac = $resAc->fetch_assoc()) {
											?>
													<div class="controls">
														<label class="control-label">Edit Name</label>
														<input class="form-control" type="text" value="<?php echo $Ac['usrName']; ?>" name="name" placeholder="John Smith">
													</div>
													<?php if (isset($errList['nameErr'])) {
														echo "<span class='text-danger'>" . $errList['nameErr'] . "</span>";
													} ?>

													<div class="controls">
														<label class="control-label">Edit Mobile</label>
														<input class="form-control" type="number" value="<?php if ($Ac['usrMobile']) {
																												echo $Ac['usrMobile'];
																											} ?>" pattern="\d*" name="mobile" placeholder="Mobile" minlength="10" maxlength="10">
													</div>

													<?php if (isset($errList['mobileErr'])) {
														echo "<span class='text-danger'>" . $errList['mobileErr'] . "</span>";
													} ?>


													<div class="controls">
														<label class="control-label">Edit Email</label>
														<input class="form-control" type="text" name="email" value="<?php echo $Ac['usrEmail']; ?>" placeholder="E-mail">
													</div>

													<?php if (isset($errList['emailErr'])) {
														echo "<span class='text-danger'>" . $errList['emailErr'] . "</span>";
													} ?>

													<input style="display: inline;" type="checkbox" value="<?php echo $Ac['usrFarmer']; ?>" name="markMe" class="checkbox" <?php if ($Ac['usrFarmer'] == 1) {
																																												echo 'checked';
																																											} ?> />

													<label>Mark self as Farmer (Treaders will be able to see your details).</label>

													<!-- Save old dbpass -->
													<input type="hidden" value="<?php echo $Ac['usrPass']; ?>" name="dbPass" required="">
											<?php }
											} ?>
										</div>
										<a href="#" class="btn btn-success" data-toggle="modal" data-target="#verifyPass">
											<span>Update</span>
										</a>
									</div>
								</div>


								<!-- Password confirmation modal box -->
								<div class="modal fade" id="verifyPass" tabindex="-1" role="dialog">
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
													<h3 class="agileinfo_sign">Verify Password</h3>
													<p>
														Enter Password to update account details.
													</p>

													<div class="styled-input agile-styled-input-top">
														<input type="password" placeholder="Enter Password" name="formPass" required="">
													</div>

													<input type="submit" name="updateAc" value="Submit">
												</div>
											</div>
										</div>
										<!-- //Modal content-->
									</div>
								</div>
								<!-- End Password -->
							</form>
							<div class="row">
								<!-- Adress -->
								<?php
								// get all adress
								$adressListSQL = "SELECT * FROM adressbook WHERE usrId=$usrLoggedInId ORDER BY adressbook.aId ASC";

								$adressList = $conn->query($adressListSQL);
								$s = 0;
								if ($adressList->num_rows > 0) {
								?>
									<br>
									<div class="mt-2">
										<div class="address_form_agile">
											<h4 class="ml-2 mt-2 text-danger" style="margin-bottom: 0;">Address List</h4>
											<div class="section group">

												<div class="box">
													<div class="box_content">

														<?php
														while ($adressItem = $adressList->fetch_assoc()) {
															++$s;
														?>
															<div class="col-md-4 col-sm-6 mt-2" style="text-transform:capitalize">

																<address>
																	<?php
																	echo '<b>' . $adressItem['aName'] . '</b>, <a href="tel:' . $adressItem['aMobile'] . '" style="text-decoration:none">' . $adressItem['aMobile'] . '</a>, <br>' . $adressItem['aColony'] . ' , ' . $adressItem['aArea'] . ', <br>' . $adressItem['aCity'] . ' - ' . $adressItem['aPincode'] . ', ' . $adressItem['aState'] . ' . <br> <b>Address Type : </b>' . $adressItem['aType'] . '.<br><b>Landmark : </b>' . $adressItem['aLandmark'];
																	?>
																</address>

																<?php include("./components/editAddress.php"); ?>

																<div class="row">
																	<div class="col-xs-6">
																		<a class="btn btn-success" href="#" data-toggle="modal" data-target="#editAddress<?php echo $adressItem['aId'] ?>" title="Edit this address">
																			<i class="fa fa-edit"></i>
																		</a>
																	</div>

																	<div class="col-xs-6">
																		<a class="btn btn-danger" title="Delete this address" href='?delA=<?php echo $adressItem['aId']; ?>' onclick='return confirm("Do you want to Remove this Address ?");'>
																			<i class="fa fa-trash-o"></i>
																		</a>
																	</div>
																</div>
															</div>
														<?php } ?>
													</div>
												</div>
											</div>
										</div>
									</div>
								<?php } ?>

							</div>
							<br><br>
							<!-- Add New Address -->
							<div class="">
								<a href="#" data-toggle="modal" data-target="#newAddress" style="text-decoration: none;display: block;">
									<span class="fa fa-plus" aria-hidden="true"></span> Add Address
								</a>
							</div>

							<?php include("./components/addAddress.php"); ?>

							<!-- End New Address -->
						</div>

						<div>
							<div class="vertical_post check_box_agile">
								<div class="row">
									<?php
									$sql1 = "SELECT DISTINCT invoiceNo,usrId,createdAt,ordStatus FROM orders WHERE usrId = $usrLoggedInId ORDER BY createdAt DESC";
									$result1 = $conn->query($sql1);
									if ($result1->num_rows > 0) {
										while ($row1 = $result1->fetch_assoc()) {
											$grand_total = 0;
											$sql = "SELECT * FROM orders INNER JOIN products ON orders.proId=products.proId WHERE orders.usrId = $usrLoggedInId AND orders.invoiceNo='" . $row1['invoiceNo'] . "'";
											$result = $conn->query($sql);
											if ($result->num_rows > 0) {
												echo "
									<h4>My Orders</h4>
									<div class='tbl-scroll'>
										<table border='2' class='table table-responsive'>
											<thead>
												<tr>
													<th colspan='4'>
														<p style='display:inline' class='text-left text-danger'>";

												$s = $row1['createdAt'];
												$dt = new DateTime($s);

												$date = $dt->format('d/m/Y');
												$time = $dt->format('h:i A');

												echo $date, ' | ', $time;
												echo  "	</p>
														<p style='display:inline;margin-left:25%;color:orange' class='text-center' > " . $row1['invoiceNo'] . "</p>";

												if ($row1['ordStatus'] == "Placed") {
													echo "<a href='components/can_ord.php?i=" . $row1['invoiceNo'] . "' onclick='return confirm('Do you want to Cancel this Order?');'>
															<button style='float:right;'  type='button' class='btn btn-danger btn-xs'  >
																Cancel
															</button>
															</a>";
												} elseif ($row1['ordStatus'] == "Confirmed") {
													echo "<a href='invoice/?i=" . $row1['invoiceNo'] . "&c=" . $row1['usrId'] . "&s=" . $row1['ordStatus'] . "'><button style='float:right;'  type='button' onclick='return confirm('Do you want to get Invoice?');' class='btn btn-success btn-xs'>Print Bill</button></a>";
												} else {
													echo "<a href='invoice/?i=" . $row1['invoiceNo'] . "&c=" . $row1['usrId'] . "&s=" . $row1['ordStatus'] . "'><button style='float:right;background-color:red'  type='button' onclick='return confirm('Do you want to get Invoice?');' class='btn btn-danger btn-xs'>Print Bill</button></a>";
												}
												echo "
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th class='text-info'>Product Name</th>
                                                        <th class='text-info text-center'>Price</th>
                                                        <th class='text-info text-center'>Quantity</th>
                                                        <th class='text-info text-right'>Total</th>
                                                    </tr>
                                                </thead>
                                            ";
												while ($row = $result->fetch_assoc()) {
													$grand_total = $grand_total + $row['amount'];

													echo "
                                                <tr>
                                                    <td>";

													$getProImg = "SELECT * FROM productimages WHERE proId=" . $row['proId'] . " LIMIT 1";
													$imgres = $conn->query($getProImg);
													if ($imgres->num_rows > 0) {
														while ($irow = $imgres->fetch_assoc()) {
															echo '
																			<img src="admin/' . $irow['proImgUrl'] . '" alt="' . $row['proTitle'] . '" style="width:20%;height:50px">
																			
																		';
														}
													}

													echo "
                                        
                                                   " . $row['proTitle'] . "</td>
                                                    
                                                    <td class='text-center'>₹ " . $row['amount'] / $row['qty'] . "</td>
                                                    <td class='text-center'>" . $row['qty'] . "</td>
                                                    <td class='text-right'>₹ " . $row['amount'] . "</td>
                                                </tr>";

													$status = "";
													$col_status = "";

													if ($row['ordStatus'] == "Placed") {
														$status = "Placed";
														$col_status = "orange";
													} elseif ($row['ordStatus'] == "Confirmed") {
														$status = "Confirmed";
														$col_status = "green";
													} elseif ($row['ordStatus'] == "Cenceled") {
														$status = "Cancelled";
														$col_status = "red";
													}
												}
												echo
												"
                                            <tr>
                                                <td colspan='4'>
                                                    <span style='float:right;font-size:1.5em'>Total Bill :- ₹ $grand_total</span><br>";

												echo "
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan='4' style='background-color:$col_status;color:white;'>
                                                    <center><span>Status = $status</span></center>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
									</div>			
                                    <br><br>";
											}
										}
									} else {
										echo '
											<div style="text-align:center">
												<h4>There are no orders</h4>
												<a href="products.php">Buy Now</a>
											</div>';
									}
									?>

								</div>
							</div>
						</div>
						<div>
							<div class="vertical_post">
								<form action="./components/soilTestReq.php" method="post">
									<h5>Rise Soil Test Request</h5>
									<caption for=""> Select your address</caption>
									<br><br>
									<div class="section_room_pay">
										<select class="year" name="aId">
											<?php
											// get all adress
											$adressListSQL = "SELECT * FROM adressbook WHERE usrId=$usrLoggedInId ORDER BY adressbook.aId ASC";

											$adressList = $conn->query($adressListSQL);
											if ($adressList->num_rows > 0) {
												while ($adressItem = $adressList->fetch_assoc()) {
													echo '<option value="' . $adressItem['aId'] . '">
														' . $adressItem['aName'] . ' ( ' . $adressItem['aMobile'] . ' ), ' . $adressItem['aColony'] . ' , ' . $adressItem['aArea'] . ', ' . $adressItem['aCity'] . ' - ' . $adressItem['aPincode'] . ', ' . $adressItem['aState'] . '
													</option>';
												}
											} ?>
										</select>
									</div>
									<input type="submit" name="soilTestReq" value="Submit">
								</form>
								<br>
							</div>
							<div>
								<h5>Soil Test History</h5>
								<div class="tbl-scroll">
									<table class="table table-responsive">
										<thead>
											<tr>
												<th>#</th>
												<th>Test Number</th>
												<th>Address</th>
												<th>Status</th>
												<th>Result / Report</th>
												<th>Rised At</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$sr = 0;
											$stStatus = '';
											$oResult = '';
											// get all soil test
											$soilTListSQL = "SELECT *, s.createdAt as risedAt FROM soil_testing as s INNER JOIN adressbook as a ON s.aId = a.aId WHERE s.usrId = $usrLoggedInId ORDER BY s.createdAt DESC";

											$soilTList = $conn->query($soilTListSQL);
											if ($soilTList->num_rows > 0) {
												while ($soilTItem = $soilTList->fetch_assoc()) {

													if ($soilTItem['stStatus'] == 0) {
														$stStatus = '<b class="text-danger">Pending</b>';
														$oResult = '<b class="text-info">Testing will start after sample collection.</b>';
													} else if ($soilTItem['stStatus'] == 1) {
														$stStatus = '<b class="text-warning">Testing</b>';
														$oResult = '<b class="text-info">Result will be avilable after testing.</b>';
													} else if ($soilTItem['stStatus'] == 2) {
														$stStatus = '<b class="text-success">Completed</b>';
														$oResult = '
														<a href="#" data-toggle="modal" data-target="#viewResult' . $soilTItem['stNo'] . '" style="text-decoration: none;	display: block;">
															<span class="fa fa-eye" aria-hidden="true"></span> View Report
														</a>
														';
													}

													// Date Formate
													$oD = $soilTItem['risedAt'];
													$dt = new DateTime($oD);

													$date = $dt->format('d/m/Y');
													$time = $dt->format('h:i A');

													echo '
											<tr>
												<td>' . ++$sr . '</td>
												<td>' . $soilTItem['stNo'] . '</td>
												<td>
													<address>
														<b>' . $soilTItem['aName'] . '</b>, <a href="tel:' . $soilTItem['aMobile'] . '" style="text-decoration:none">' . $soilTItem['aMobile'] . '</a>, <br>' . $soilTItem['aColony'] . ' , ' . $soilTItem['aArea'] . ', <br>' . $soilTItem['aCity'] . ' - ' . $soilTItem['aPincode'] . ', ' . $soilTItem['aState'] . ' . <br> <b>Address Type : </b>' . $soilTItem['aType'] . '.<br><b>Landmark : </b>' . $soilTItem['aLandmark'] . '
													</address>
												</td>
												<td>' . $stStatus . '</td>
												<td>
													' . $oResult . '
												</td>
												<td>
													' . $date, ' | ', $time . '
												</td>
											</tr>

											<div class="modal fade" id="viewResult' . $soilTItem['stNo'] . '" tabindex="-1" role="dialog">
												<div class="modal-dialog" style="width: 80% !important;height:500px!important">
													<!-- Modal content-->
													<div class="modal-content" >
														<div class="modal-header">
															<button type="button" class="close" data-dismiss="modal">&times;</button>
														</div>
														<div class="modal-body modal-body-sub_agile">
															<iframe border="0" width="100%" height="500px" src="admin/' . $soilTItem['stResult'] . '">

															</iframe>
														</div>
													</div>
												</div>
											</div>
										';
												}
											} else {
												echo '<td colspan="6">
													<h3 class="text-center text-danger">No Soil Test History Found </h3>
												</td>';
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>

						<div>
							<div class="vertical_post">
								<h5>Our Treaders / Buys</h5>

								<div class="tbl-scroll">
									<table class="table table-responsive">
										<thead>
											<tr>
												<th>#</th>
												<th>Name</th>
												<th>Mobile</th>
												<th>Email</th>
												<th>Adress</th>
												<th style="text-align: center;">Chat Box</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$sr = 0;
											$fetchAc = "SELECT * FROM treader_data WHERE acStatus = 'active'";
											$resAc = $conn->query($fetchAc);
											if ($resAc->num_rows > 0) {
												while ($Ac = $resAc->fetch_assoc()) {
											?>
													<tr>
														<td>
															<b>
																<?php echo ++$sr; ?>
															</b>
														</td>
														<td style="text-transform: capitalize;">
															<?php echo $Ac['trdName']; ?>
														</td>
														<td>
															<a href="tel:91<?php echo $Ac['trdMobile']; ?>">
																<?php echo $Ac['trdMobile']; ?>
															</a>
														</td>
														<td>
															<a href="mailto:<?php echo $Ac['trdEmail']; ?>">
																<?php echo $Ac['trdEmail']; ?>
															</a>
														</td>
														<td>
															<?php echo '<address>
																<b>' . $Ac['shope_no'] . '</b>, ' . $Ac['street_name'] . ', <br>
																' . $Ac['area_name'] . ', ' . $Ac['city_name'] . ' - ' . $Ac['pin_code'] . '.<br>
																' . $Ac['state_name'] . '
															</address>';
															?>
														</td>
														<td style="text-align: center;">
															<a href="#" data-toggle="modal" data-target="#chatBox<?php echo $sr; ?>" title="Start Chat">
																<i class="fa fa-envelope text-danger fa-lg"></i>
															</a>
														</td>
													</tr>

													<!-- Chat Box -->
													<div class="modal fade" id="chatBox<?php echo $sr; ?>" tabindex="-1" role="dialog">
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
																	<div class="modal_body_left modal_body_left1" style="overflow: hidden">
																		<h3 class="agileinfo_sign">
																			Chat Box
																		</h3>
																		<p>
																			Your chatting with
																			<span class="text-danger" style="text-transform: capitalize;"><?php echo $Ac['trdName']; ?></span>
																		</p>
																		
																		<div class="message-box">
																		<?php
																				$fetchMsg = "SELECT * FROM message_box ORDER BY sentAt ASC";
																				$resMsg = $conn->query($fetchMsg);
																				if ($resMsg->num_rows > 0) {
																					while ($Msg = $resMsg->fetch_assoc()) {
																						if ($Msg['sendTo'] == $usrLoggedInId && $Msg['sendFrom'] == $Ac['trdId']) {
																							echo '<div class="col left">
																								<span class="from">
																								' . $Msg['msgBody'] . '
																								</span>
																							</div>';
																						} else if ($Msg['sendTo'] == $Ac['trdId'] && $Msg['sendFrom'] == $usrLoggedInId) {
																							echo '<div class="col right">
																								<span class="to">
																								' . $Msg['msgBody'] . '
																								</span>
																							</div>';
																						}
																					}
																				}
																				?>
																		</div>
																		<form action="./components/sendMessage.php" method="POST">
																			<textarea class="form-control" type="text" name="body" rows="2" placeholder="Type message here"></textarea>

																			<!-- Start Hidden Inputs -->
																			<input type="hidden" name="to" value="<?php echo $Ac['trdId']; ?>">
																			<input type="hidden" name="from" value="<?php echo $usrLoggedInId ?>">
																			<input type="hidden" name="sendBy" value="usr">
																			<input type="hidden" name="chatBoxId" value="chatBox<?php echo $sr; ?>">
																			<!-- End Hidden Inputes -->

																			<button class="btn btn-info btn-sm mt-2" type="submit" name="send" title="Send message">
																				<i class="fa fa-paper-plane fa-lg"></i>
																			</button>

																			<button class="btn btn-warning btn-sm mt-2" type="reset" name="reset" title="Clear">
																				<i class="fa fa-eraser fa-lg"></i>
																			</button>

																			<button class="btn btn-success btn-sm mt-2" type="button" onclick="window.location.assign('profile.php?chat=chatBox<?php echo $sr; ?>#menu4')">
																				<i class="fa fa-refresh fa-lg"></i>
																			</button>
																		</form>
																	</div>
																</div>
															</div>
															<!-- //Modal content-->
														</div>
													</div>
													<!-- Chat Box -->

											<?php }
											}
											?>
										</tbody>
									</table>
								</div>

							</div>
						</div>


					</div>
				</div>
				<!--Plug-in Initialisation-->
			</div>
		</div>
	</div>
	<!-- Main Page Code Ends -->

	<!-- Start JS Scripts -->
	<?php include('components/footer.php'); ?>
	<!-- End Js Scripts -->
	<!-- Start Footer -->
	<?php include('includes/script.php'); ?>
	<!-- End Footer -->
	<?php
	if (isset($_GET['chat'])) {
		echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#' . $_GET['chat'] . '").modal("show");
              });
        </script>';
	}
	?>
	<!-- easy-responsive-tabs -->
	<link rel="stylesheet" type="text/css" href="dist/css/easy-responsive-tabs.css " />
	<script src="dist/js/easyResponsiveTabs.js"></script>

	<script>
		$(document).ready(function() {
			//Horizontal Tab
			$('#menu').easyResponsiveTabs({
				type: 'default', //Types: default, vertical, accordion
				width: 'auto', //auto or any width like 600px
				fit: true, // 100% fit in a container
				tabidentify: 'hor_1', // The tab groups identifier
				activate: function(event) { // Callback function if tab is switched
					var $tab = $(this);
					var $info = $('#nested-tabInfo');
					var $name = $('span', $info);
					$name.text($tab.text());
					$info.show();
				}
			});

		});
	</script>
	<!-- //easy-responsive-tabs -->
</body>

</html>