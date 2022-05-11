<?php
require_once('./config.php');

if (!isset($_COOKIE['trdInfo'])) {
	if (!isset($_SESSION['trdInfo'])) {

		$_SESSION['note_type'] = 'error';
		$_SESSION['note_text'] = '<b>Note : </b> You are not logged in.';

		header("Location: index.php");
		exit();
	}
}

$thisPage = 'Treader Profile';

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

		.myC {
			padding-left: 0 !important;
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
		$trdName = mysqli_real_escape_string($conn, $_POST['name']);
		$trdEmail = mysqli_real_escape_string($conn, $_POST['email']);
		$trdMobile = mysqli_real_escape_string($conn, $_POST['mobile']);
		$shope_no = mysqli_real_escape_string($conn, $_POST['shope_no']);
		$street_name = mysqli_real_escape_string($conn, $_POST['street_name']);
		$area_name = mysqli_real_escape_string($conn, $_POST['area_name']);
		$city_name = mysqli_real_escape_string($conn, $_POST['city_name']);
		$pin_code = mysqli_real_escape_string($conn, $_POST['pin_code']);
		$state_name = mysqli_real_escape_string($conn, $_POST['state_name']);

		$dbPass = mysqli_real_escape_string($conn, $_POST['dbPass']);
		$formPass = mysqli_real_escape_string($conn, $_POST['formPass']);

		$currentDate = date("Y-m-d H:i:s");

		$errList = updateAcValid();

		if ($dbPass == md5($formPass)) {
			if (!count($errList)) {

				$fetch = "SELECT trdEmail,acStatus FROM treader_data WHERE trdEmail = '$trdEmail' AND acStatus = 'active'";

				$isAny = $conn->query($fetch);

				if ($isAny->num_rows < 2) {

					$sql = "UPDATE treader_data SET trdName = '$trdName', trdEmail = '$trdEmail', trdMobile = $trdMobile,shope_no=$shope_no,street_name='$street_name',area_name='$area_name',city_name='$city_name',pin_code=$pin_code,state_name='$state_name', updatedAt = '$currentDate' WHERE trdId = $trdLoggedInId";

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
					<ul class="resp-tabs-list hor_1 pro-menu-2">
						<li>Account</li>
						<li>Farmers</li>
					</ul>
					<div class="resp-tabs-container hor_1">
						<!-- Start Account Details -->
						<div>
							<form action="" method="post" class="creditly-card-form agileinfo_form">
								<div class="creditly-wrapper wthree, w3_agileits_wrapper">
									<div class="credit-card-wrapper">
										<div class="first-row form-group">
											<?php
											$fetchAc = "SELECT * FROM treader_data WHERE trdId = $trdLoggedInId";
											$resAc = $conn->query($fetchAc);
											if ($resAc->num_rows > 0) {
												while ($Ac = $resAc->fetch_assoc()) {
											?>
													<div class="controls">
														<label class="control-label">Edit Name</label>
														<input class="form-control" type="text" value="<?php echo $Ac['trdName']; ?>" name="name" placeholder="John Smith">
													</div>
													<?php if (isset($errList['nameErr'])) {
														echo "<span class='text-danger'>" . $errList['nameErr'] . "</span>";
													} ?>

													<div class="controls">
														<label class="control-label">Edit Mobile</label>
														<input class="form-control" type="number" value="<?php if ($Ac['trdMobile']) {
																												echo $Ac['trdMobile'];
																											} ?>" name="mobile" pattern="\d*" placeholder="Mobile" minlength="10" maxlength="10">
													</div>

													<?php if (isset($errList['mobileErr'])) {
														echo "<span class='text-danger'>" . $errList['mobileErr'] . "</span>";
													} ?>


													<div class="controls">
														<label class="control-label">Edit Email</label>
														<input class="form-control" type="text" name="email" value="<?php echo $Ac['trdEmail']; ?>" placeholder="E-mail">
													</div>

													<?php if (isset($errList['emailErr'])) {
														echo "<span class='text-danger'>" . $errList['emailErr'] . "</span>";
													} ?>

													<div class="col-md-4 myC">
														<label class="control-label">Edit Shop Number</label>
														<input class="form-control" type="number" pattern="\d*" minlength="1" maxlength="10" value="<?php echo $Ac['shope_no']; ?>" name="shope_no" placeholder="Enter Shop Number">
													</div>

													<div class="col-md-4 myC">
														<label class="control-label">Edit Street Name</label>
														<input class="form-control" type="text" value="<?php echo $Ac['street_name']; ?>" name="street_name" placeholder="Enter Street Name">
													</div>

													<div class="col-md-4 myC">
														<label class="control-label">Edit Area Name</label>
														<input class="form-control" type="text" value="<?php echo $Ac['area_name']; ?>" name="area_name" placeholder="Enter Area Name">
													</div>

													<div class="col-md-4 myC">
														<label class="control-label">Edit City Name</label>
														<input class="form-control" type="text" value="<?php echo $Ac['city_name']; ?>" name="city_name" placeholder="Enter City Name">
													</div>

													<div class="col-md-4 myC">
														<label class="control-label">Edit Pincode</label>
														<input class="form-control" type="number" value="<?php echo $Ac['pin_code']; ?>" name="pin_code" placeholder="Enter Pincode" pattern="\d*" minlength="6" maxlength="6">
													</div>

													<div class="col-md-4 myC">
														<label class="control-label">Edit State Name</label>
														<input class="form-control" type="text" value="<?php echo $Ac['state_name']; ?>" name="state_name" placeholder="Enter State Name">
													</div>

													<!-- Save old dbpass -->
													<input type="hidden" value="<?php echo $Ac['trdPass']; ?>" name="dbPass" required="">
											<?php }
											} ?>
										</div>
										<a href="#" class="btn btn-success" data-toggle="modal" data-target="#verifyTrdPass">
											<span>Update</span>
										</a>
									</div>
								</div>


								<!-- Password confirmation modal box -->
								<div class="modal fade" id="verifyTrdPass" tabindex="-1" role="dialog">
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
						</div>
						<!-- End Account Details -->

						<div>
							<div class="vertical_post">
								<h5>Our Farmers</h5>
								<div class="tbl-scroll">

									<table class="table">
										<thead>
											<tr>
												<th>#</th>
												<th>Name</th>
												<th>Mobile</th>
												<th>Email</th>
												<th style="text-align: center;">Chat Box</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$sr = 0;
											$fetchAc = "SELECT * FROM user_data WHERE usrFarmer = 1 AND acStatus = 'active'";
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
															<?php echo $Ac['usrName']; ?>
														</td>
														<td>
															<a href="tel:91<?php echo $Ac['usrMobile']; ?>">
																<?php echo $Ac['usrMobile']; ?>
															</a>
														</td>
														<td>
															<a href="mailto:<?php echo $Ac['usrEmail']; ?>">
																<?php echo $Ac['usrEmail']; ?>
															</a>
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
																			<span class="text-danger" style="text-transform: capitalize;"><?php echo $Ac['usrName']; ?></span>
																		</p>
																		
																		<div class="message-box">
																			<?php

																			$fetchMsg = "SELECT * FROM message_box ORDER BY sentAt ASC";
																			$resMsg = $conn->query($fetchMsg);
																			if ($resMsg->num_rows > 0) {
																				while ($Msg = $resMsg->fetch_assoc()) {
																					if ($Msg['sendTo'] == $trdLoggedInId && $Msg['sendFrom'] == $Ac['usrId']) {
																						echo '<div class="col left">
																								<span class="from">
																								' . $Msg['msgBody'] . '
																								</span>
																							</div>';
																					} else if ($Msg['sendTo'] == $Ac['usrId'] && $Msg['sendFrom'] == $trdLoggedInId) {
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
																			<input type="hidden" name="to" value="<?php echo $Ac['usrId']; ?>">
																			<input type="hidden" name="from" value="<?php echo $trdLoggedInId ?>">
																			<input type="hidden" name="sendBy" value="trd">
																			<input type="hidden" name="chatBoxId" value="chatBox<?php echo $sr; ?>">
																			<!-- End Hidden Inputes -->

																			<button class="btn btn-info btn-sm mt-2" type="submit" name="send" title="Send message">
																				<i class="fa fa-paper-plane fa-lg"></i>
																			</button>

																			<button class="btn btn-warning btn-sm mt-2" type="reset" name="reset" title="Clear">
																				<i class="fa fa-eraser fa-lg"></i>
																			</button>

																			<button class="btn btn-success btn-sm mt-2" type="button" onclick="window.location.assign('treaderProfile.php?chat=chatBox<?php echo $sr; ?>#menu2')">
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