<?php
require_once('./config.php');

$thisPage = 'Home';

// Delete unverified user account after 2 days
mysqli_query($conn, "DELETE FROM user_data WHERE datediff(now(), user_data.createdAt) > 2 AND acStatus = 'inactive'");

require("./components/addToCart.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<!-- CSS Styles -->
	<?php include('includes/style.php'); ?>
	<!-- End CSS Styles -->

</head>

<body>
	<!-- Start Header -->
	<?php include('components/header.php'); ?>
	<!-- End Header -->
	<!-- Start Banner -->
	<?php include('components/banner.php'); ?>
	<!-- End Banner -->

	<!-- Main Page Code Starts -->
	<!-- Important Links Starts -->
	<div class="featured-section mt-3" style="padding-bottom: 0;">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l">Important Links
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<div class="content-bottom-in">
				<!-- first section (nuts) -->
				<style>
				    .impLink{
    				    box-shadow: 2px 2px 5px darkgrey;
    				    padding:5px;
    				    background:skyblue;
    				    border-radius:5px; 
    				    margin-bottom:2%;
				    }
				</style>
				<div class="row text-center">
					<div class="col-md-3 impLink" >
						<b><a href="7-12.php" style="color:white">Information of 7/12</a></b>
					</div>
					<div class="col-md-3 impLink">
						<b><a href="schemes.php" style="color:white">Government Schems</a></b>
					</div>
					<div class="col-md-3 impLink">
						<b><a href="profile.php#menu3" style="color:white">Test Your Soil</a></b>
					</div>
					<div class="col-md-3 impLink">
						<b><a href="profile.php#menu4" style="color:white">Treaders / Buys</a></b>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Important Links Ends -->
	<!-- All BRANDS -->
	<div class="featured-section brand-view" id="projects">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l"> Brands
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
			<div class="parent content-bottom-in">
				<div class="child d-flex justify-content-start">
					<?php
					$fetchBrands = "SELECT * FROM brand ORDER BY brdName";
					$resBrands = $conn->query($fetchBrands);
					if ($resBrands->num_rows > 0) {
						while ($brands = $resBrands->fetch_assoc()) {
							echo '
					<form action="products.php" method="post" name="brdform' . $brands['brdId'] . '" class="dis-inline">
						<a href="javascript:document.brdform' . $brands['brdId'] . '.submit()" class="dis-inline">
							<img class="brandLogo" src="admin/' . $brands['brdLogoUrl'] . '" alt=""/>
							<input type="hidden" name="brand" value="' . $brands['brdId'] . '*' . $brands['brdName'] . '"/>
						</a>
					</form>
					';
						}
					}
					?>
				</div>
			</div>
		</div>
	</div>
	<!-- New Added Products -->
	<div class="featured-section" id="projects">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l"> New Launched Products
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
			<div class="content-bottom-in" id="buyNew">
				<ul id="flexiselDemo1">
					<?php
					$sql = "SELECT * FROM products ORDER BY proId DESC LIMIT 20";
					$result = $conn->query($sql);
					if ($result->num_rows > 0) {
						while ($row = $result->fetch_assoc()) {
							echo '
					<li>
						<div class="w3l-specilamk">
							<div class="speioffer-agile">
								<a href="details.php?q=' . $row['proTitle'] . '">
								';
							$sql2 = "SELECT * FROM productimages WHERE proId = " . $row['proId'] . " LIMIT 1";
							$result2 = $conn->query($sql2);
							if ($result2->num_rows > 0) {
								while ($row2 = $result2->fetch_assoc()) {
									echo '
									<img src="admin/' . $row2['proImgUrl'] . '" alt="' . $row['proTitle'] . '">
								';
								}
							}
							echo '
								</a>
							</div>
							<div class="product-name-w3l">
								<h5>
									<a href="details.php?q=' . $row['proTitle'] . '">' . $row['proTitle'] . ' , ' . $row['proWgtVal'] . $row['proWgtUnt'] . '</a>
								</h5>
								<div class="w3l-pricehkj">
									<h6 style="color:green"><del style="color:red">₹ ' . $row['proMrp'] . '</del> ₹ ' . $row['proPrice'] . '</h6>
									<p>Save ₹ ' . ((int)$row['proMrp'] - (int)$row['proPrice']) . '</p>
								</div>
								<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
									<form action="" method="post">
										<fieldset>
											<input type="hidden" name="proId" value="' . $row['proId'] . '" />
											<input type="submit" name="addToCart" value="Add to cart" class="button" />
										</fieldset>
									</form>
								</div>
							</div>
						</div>
					</li>
					';
						}
					}
					?>
				</ul>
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
</body>

</html>