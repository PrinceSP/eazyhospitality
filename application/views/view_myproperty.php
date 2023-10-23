<section class="parallax-window" data-parallax="scroll" data-image-src="<?=$projectResult[0]->cover_property_web[0]?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2"></div>
</section>

<main>
 <div class="white_bg">
	<div class="container margin_60">
		<div class="row small-gutters categories_grid">
			<div class="col-sm-12 col-md-12">
				<div class="row small-gutters mt-md-0 mt-sm-2 align-items-center justify-content-center">
					<?php
					for($i=0; $i < count($customerResult); $i++)
					{
						echo '
							<div class="col-sm-4">
								<a href="#property-dialog" class="property_link">
									<img src="'.$customerResult[$i]->photo[1].'" alt="" class="img-fluid">
								</a>
							</div>

							<div id="property-dialog" class="zoom-anim-dialog mfp-hide property-pop">
								<div class="small-dialog-header">
									<h3>Choose</h3>
								</div>
								'.$customerResult[$i]->id.'
							</div>

						';
					}
					?>
		 </div>
		</div>
	 </div>
	</div>
 </div>
</main>
