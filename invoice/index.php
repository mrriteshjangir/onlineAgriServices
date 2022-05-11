<?php
error_reporting(0);

include("../config.php");

$cust_id = $_REQUEST['c'];

$invoice_id = $_REQUEST['i'];

$s = $_REQUEST['s'];

$p = $_REQUEST['p'];

$aid = 0;

$total_bill = 0;

?>
<html>

<head>
	<meta charset="utf-8">
	<title>Invoice</title>
	<link rel="stylesheet" href="style.css">
	<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css" rel="stylesheet">
	<link href="main-css.css" rel="stylesheet">
	<script type="text/javascript" src="main-js.js"></script>
	<script>
		function myFunction() {
			var r = confirm("Confirm Order ?");
			if (r == true) {
				txt = "Yes";
				window.location = 'order_confirm.php?i=<?php echo $invoice_id; ?>';
			} else {

			}
		}

		window.onload = () => {
			let bannerNode = document.querySelector('[alt="www.000webhost.com"]').parentNode.parentNode;
			bannerNode.parentNode.removeChild(bannerNode);
		}
	</script>
</head>

<body style="margin-top:0px;margin-left:0px; height: 10in!important; margin: 0 auto; overflow: hidden; padding: 0.3in!important;" data-ng-app="" data-ng-init="sgst1=0;sgst2=0;sgst3=0;sgst4=0;sgst5=0;sgst6=0;sgst7=0;sgst8=0;sgst9=0;sgst10=0;cgst1=0;cgst2=0;cgst3=0;cgst4=0;cgst5=0;cgst6=0;cgst7=0;cgst8=0;cgst9=0;cgst10=0;q1=0;q2=0;q3=0;q4=0;q5=0;q6=0;q7=0;q8=0;q9=0;q10=0;r1=0;r2=0;r3=0;r4=0;r5=0;r6=0;r7=0;r8=0;r9=0;r10=0">
	<div class="row">
		<img class="logo" src="logo.png" width="30%">
		<div class="col-md-4">
			<?php
			$sql = "SELECT DISTINCT invoiceNo,createdAt,aId FROM orders WHERE invoiceNo='" . $invoice_id . "'";

			$result = $conn->query($sql);

			if ($result->num_rows > 0) {

				while ($row = $result->fetch_assoc()) {

					$aId = $row['aId'];

					$ss = $row['createdAt'];
					$dt = new DateTime($ss);

					$date = $dt->format('d/m/y');
					$time = $dt->format('h:i A');


					echo "<p><b>Invoive No. : </b># " . $row['invoiceNo'] . "</p>
					
					<p><b>Date & Time : </b> " . $date, ' | ', $time . "</p>";
				}
			}

			?>
		</div>
	</div>
	<div class="row">
		<center>
			<h2 class="normal" style="color:green"><b><?php echo $projectName; ?></b></h2>
		</center>
	</div>
	<hr>
	<div class="row">
		<div class="col-sm-6">
			<h5 style="font-family: fantasy;">From,</h5>
			<?php
			$sql = "SELECT * from admin_data Where admId=1";
			$result = $conn->query($sql);
			if ($result->num_rows > 0) {
				while ($row = $result->fetch_assoc()) {
					echo '<address>
						<b>' . $projectName . '</b>, ' . $row['shope_no'] . ',<br>
						' . $row['street_name'] . ', ' . $row['area_name'] . ',<br>
						' . $row['city_name'] . ' - ' . $row['pin_code'] . '.<br>
						' . $row['state_name'] . '<br>
						<b>Mob.    :</b> +91 ' . $row['admMobile'] . '<br>
						<b>Email . :</b> ' . $row['admEmail'] . '
					</address>';
				}
			}
			?>
		</div>
		<div class="col-sm-6">
			<h5 style="font-family: fantasy;">Ship To,</h5>
			<?php
			$sql = "SELECT * FROM adressbook WHERE aId = $aId";

			$result = $conn->query($sql);

			if ($result->num_rows > 0) {

				while ($row = $result->fetch_assoc()) {
			?>
					<address style="text-transform:capitalize">
						<?php
						echo '<b>' . $row['aName'] . '</b>, <a href="tel:' . $row['aMobile'] . '" style="text-decoration:none">' . $row['aMobile'] . '</a>, <br>' . $row['aColony'] . ' , ' . $row['aArea'] . ', <br>' . $row['aCity'] . ' - ' . $row['aPincode'] . ', ' . $row['aState'] . ' . <br> <b>Address Type : </b>' . $row['aType'] . '.<br><b>Landmark : </b>' . $row['aLandmark'];
						?>
					</address>
			<?php
				}
			}

			?>
		</div>
	</div>
	<hr>
	<table class="inventory">
		<?php
		$sql = "SELECT * FROM orders WHERE invoiceNo='" . $invoice_id . "'";

		$result = $conn->query($sql);

		if ($result->num_rows > 0) {

			$item_name = "";

			echo "<thead style='font-size:13px'>
				
				    <tr>
				
				        <th width='6%'>#</th>
				
				        <th width='40%'>Product Name</th>
				
				        <th>Unit Price</th>
				
				        <th>Quantity</th>
				
				        <th style='text-align:right;padding-right:2%'>Total</th>
				
				    </tr>
				
				    </thead>";

			$i = 1;

			while ($row = $result->fetch_assoc()) {

				$sql1 = "SELECT * FROM products WHERE proId='" . $row['proId'] . "'";

				$result1 = $conn->query($sql1);



				if ($result1->num_rows > 0) {

					while ($row1 = $result1->fetch_assoc()) {

						$item_name = $row1['proTitle'];

						$u = $row1['proPrice'];
					}
				}

				echo "<tr style='font-size:12px;'>
				
				               <td style='text-align:center'><b>" . $i++ . "</b></td>
				
				               <td>" . $item_name . "</td>
				
				               <td style='text-align: center;'>₹ " . $u . "</td>
				
				               <td style='text-align: center;'>" . $row['qty'] . "</td>
				
				               <td style='text-align: right;padding-right:2%'>₹ " . $row['amount'] . "</td>
				
				            </tr>";



				$total_bill = $total_bill + $row['amount'];
			}

			echo "
				
				            
				
				<thead style='font-size:13px'>
	
					<tr>
	
						<th style='background:transparent;border:none'></th>
	
						<th style='background:transparent;border:none'></th>
	
						<th style='text-align: right;border-right:none'></th>
	
						<th style='text-align: right;border-left:none'>Net Amount</th>
	
						<th style='text-align: right;padding-right:2%'>₹ " . $total_bill . "</th>
	
					</tr>
	
					</thead>";
		}

		?>
	</table>
	<hr>
	<div class="row" style="text-align: center;">
		<img src="thank1.png" style="width:20%">
	</div>
	<center>
		<h4 class="normal">!! Visit Again !!</h4>
	</center>
	<div class="row">
		<div class="col-md-12">
			<p><b>NOTE:<br></b>
				1. Once sold Item are Not Refundable.<br>
				2. Goods Once Sold will Not be Taken Back.<br>
			</p>
		</div>
	</div>

	<?php if ($s == 'Placed') {
		echo '<div style="background:orange;p-2;color:white"><h1>Pending</h1></div>';
	} else if ($s == 'Confirmed') {
		echo '<div style="background:green;p-2;color:white"><h1>Confirmed</h1></div>';
	} else {
		echo '<div style="background:red;p-2;color:white"><h1>Cancelled</h1></div>';
	}
	?>


	<div class="row button-line" style="margin-top:10%">
		<div class="col-md-4">
			<center><button class="btn btn-warning" onclick="window.print();">Print</button></center>
		</div>
		<div class="col-md-4">
			<?php if ($p == 'xx') {
				echo '<center><button class="btn btn-success" onclick="myFunction();">Confirm ?</button></center>';
			} else {
			} ?>
		</div>
		<div class="col-md-4">
			<center><button class="btn btn-danger" onclick="javascript:history.go(-1)">Back</button></center>
		</div>
	</div>
</body>

</html>