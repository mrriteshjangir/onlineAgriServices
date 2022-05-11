<?php

	$sql="SELECT * FROM `banner`";
	$result = $conn->query($sql);

	$classCount = 1;
    $image_count = 0;
    $button_html = '';
    $slider_html = '';

    if ($result->num_rows > 0)
    {
		while($row = $result->fetch_assoc())
        {
			echo "
			<style>
				.carousel .item"; if ($classCount >= 2) { echo '.item' . $classCount; }
				echo "
				{
					background: -webkit-linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(admin/".$row['bnrImgUrl'] .") no-repeat;
					background: -moz-linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(admin/".$row['bnrImgUrl'] .") no-repeat;
					background: -ms-linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(admin/".$row['bnrImgUrl'] .") no-repeat;
					background: linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(admin/".$row['bnrImgUrl'] .") no-repeat;
					background-size: cover;
				}
			</style>";

            $active_class = "";
            if(!$image_count) 
            {
                $active_class = 'active';
                $image_count = 1;
            }
			if ($classCount >= 2) { 
				$active_class.='item' . $classCount; 
			}
            $image_count++;
			$slider_html.='
			<div class="item '.$active_class.'">
				<div class="container">
					<div class="carousel-caption">
						<h3>
						'.$row['bnrBigH'].'
						</h3>
						<p>Get flat
						'.$row['bnrSmlH'].'
						</p>
						<a class="button2" href="#buyNew">Shop Now </a>
					</div>
				</div>
			</div>';
            
            // Button html
            $button_html.= "<li data-target='#myCarousel' data-slide-to='".$image_count."' class='".$active_class."'></li>";

			$classCount++;
        }
    }
?>

<div id="myCarousel" class="carousel slide" data-ride="carousel">
	<!-- Indicators-->
	<ol class="carousel-indicators">
		<?php echo $button_html; ?>
	</ol>
	<div class="carousel-inner" role="listbox">
		<!-- Banner Pictures -->
		<?php echo $slider_html; ?>
	</div>
	<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
		<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
		<span class="sr-only">Previous</span>
	</a>
	<a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
		<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
		<span class="sr-only">Next</span>
	</a>
</div>
<!-- //banner -->