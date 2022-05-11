    <!-- footer -->
    <footer style="padding: 0 0 1em 0 !important;">
		<div class="container">
			<hr>
			<!-- footer third section -->
			<div class="footer-info w3-agileits-info">
				<!-- footer categories -->
				<div class="col-sm-5 address-right">
					<div class="col-xs-6 footer-grids">
						<h3>Sub Categories</h3>
						
						<ul>
							<?php
							$sql="SELECT * FROM subcategory ORDER BY scatId DESC LIMIT 12";
							$res = $conn->query($sql);
							if ($res->num_rows > 0) {
							$li=1;
							while($row = $res->fetch_assoc()) {
								if($li <= 6){
									echo'
									<li>
										<form action="products.php" method="post" name="form'.$row['scatId'].'">
											<a href="javascript:document.form'.$row['scatId'].'.submit()">'.$row['scatTitle'].'</a>
											<input type="hidden" name="subcategory" value="'.$row['scatId'].'*'.$row['scatTitle'].'"/>
										</form>
									</li>';
								}elseif($li == 7){
									echo'
									</ul>
								</div>
								<div class="col-xs-6 footer-grids agile-secomk">
									<ul>
										<li>
											<form action="products.php" method="post" name="form'.$row['scatId'].'">
												<a href="javascript:document.form'.$row['scatId'].'.submit()">'.$row['scatTitle'].'</a>
												<input type="hidden" name="subcategory" value="'.$row['scatId'].'*'.$row['scatTitle'].'"/>
											</form>
										</li>
									';
								}elseif($li >= 7){
									echo'
									<li>
										<form action="products.php" method="post" name="form'.$row['scatId'].'">
											<a href="javascript:document.form'.$row['scatId'].'.submit()">'.$row['scatTitle'].'</a>
											<input type="hidden" name="subcategory" value="'.$row['scatId'].'*'.$row['scatTitle'].'"/>
										</form>
									</li>';
								}
								$li++;
							}}
						?>
							
						</ul>
						</form>
					</div>
					<div class="clearfix"></div>
				</div>
				<!-- //footer categories -->
				<!-- quick links -->
				<div class="col-sm-7 address-right">
					<div class="col-xs-6 footer-grids">
						<h3>Quick Links</h3>
						<ul>
							<li>
                                <a href="aboutUs.php">About Us</a>
                            </li>

                            <li>
                                <a href="schemes.php">Schemes</a>
                            </li>

                            <li>
                                <a href="traders.php">Traders</a>
                            </li>

                            <li>
                                <a href="tips.php">Tips</a>
                            </li>

                            <li>
                                <a href="faqs.php">Faqs</a>
                            </li>

                            <li>
                                <a href="contactUs.php">Contact</a>
                            </li>
						</ul>
					</div>
					<div class="col-xs-6 footer-grids">
						<h3>Get in Touch</h3>
						<?php
							$sql = "SELECT * FROM admin_data WHERE admId = 1";
							$res = $conn->query($sql);
							if ($res->num_rows > 0) {
								while($row = $res->fetch_assoc()) {
						?>
						<ul>
							<li>
								
								<address class="text-justify">
								<i class="fa fa-map-marker"></i>
									<a href="#"><?php 
									echo $row['shope_no'].', '.$row['street_name'].', '.$row['area_name'].', '.	$row['city_name'].' - '.$row['pin_code'].' ( '.$row['state_name'].' )';
									?></a>
								</address>
								</li>
							<li>
								<i class="fa fa-mobile"></i>
								<a href="tel:+91<?php echo $row['admMobile'] ?>"> +91- <?php echo $row['admMobile'] ?></a> </li>
							
							<li>
								<i class="fa fa-envelope-o"></i>
								<a href="mailto:<?php echo $row['admEmail'] ?>"> <?php echo $row['admEmail'] ?></a>
							</li>
						</ul>
						<?php
						}}
						?>
					</div>
				</div>
				<!-- //quick links -->
				<!-- social icons -->
				<!-- <div class="col-sm-2 footer-grids  w3l-socialmk">
					<h3>Follow Us on</h3>
					<div class="social">
						<ul>
							<li>
								<a class="icon fb" href="#">
									<i class="fa fa-facebook"></i>
								</a>
							</li>
							<li>
								<a class="icon tw" href="#">
									<i class="fa fa-twitter"></i>
								</a>
							</li>
							<li>
								<a class="icon gp" href="#">
									<i class="fa fa-google-plus"></i>
								</a>
							</li>
						</ul>
					</div>
				</div> -->
				<!-- //social icons -->
				<div class="clearfix"></div>
			</div>
			<!-- //footer third section -->

			<hr>

			<!-- footer fourth section (text) -->
			<div class="agile-sometext">
				<!-- brands -->
				<div class="sub-some">
					<h5>Popular Brands</h5>
					<ul>
						<?php
							$fetchBrands="SELECT * FROM brand ORDER BY brdName";
							$resBrands = $conn->query($fetchBrands);
							if ($resBrands->num_rows > 0) {
							while($row = $resBrands->fetch_assoc()) {
							echo'
							<li>
								<form action="products.php" method="post" name="sform'.$row['brdId'].'">
									<a href="javascript:document.sform'.$row['brdId'].'.submit()">'.$row['brdName'].'</a>
									<input type="hidden" name="brand" value="'.$row['brdId'].'*'.$row['brdName'].'"/>
								</form>
							</li>';
							}}
						?>
					</ul>
				</div>
				<!-- //brands -->
				
			</div>
			<!-- //footer fourth section (text) -->
		</div>
	</footer>
	<!-- //footer -->
	<!-- copyright -->
	<div class="copy-right">
		<div class="container">
			<p>© 2022 Online Agri Services. All rights reserved | Design by
				<a href="index.php"> OAS</a>
			</p>
		</div>
	</div>
	<!-- //copyright -->