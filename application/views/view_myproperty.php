<?php
$api_img = $this->config->item('api_img');
?>
<section class="parallax-window" data-parallax="scroll" data-image-src="<?= $projectResult[0]->cover_property_web[0] ?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2"></div>
</section>
<script>
	function validateInput(inputElement) {
		var maxValue = parseFloat(inputElement.getAttribute('max'));
		var enteredValue = parseFloat(inputElement.value);

		if (enteredValue > maxValue) {
			inputElement.value = maxValue;
		}
	}
</script>
<main>
	<div class="white_bg">
		<div class="container margin_60">
			<div class="row small-gutters categories_grid">
				<div class="col-sm-12 col-md-12">
					<div class="row small-gutters mt-md-0 mt-sm-2 align-items-center justify-content-center">

						<div class="col-sm-4">
							<a id="<?= $customerResult[0]->id ?>" href="#property-dialog-1" class="property_link entrustProperty">
								<img src="<?= $api_img . "Property5.jpg" ?>" alt="" class="img-fluid" style="filter: blur(8px);-webkit-filter: blur(8px);">
								<div class="wrapper">
									<img style="height:100px;width:100px;position:absolute;top:-70%;left:37%;" src="<?= $projectResult[0]->icon_web[0] ?>" />
									<h2>Anagata</h2>
									<h2 style="margin-bottom:10px;">Tanjung Benoa Bali</h2>
								</div>
							</a>
						</div>
						<div id="property-dialog-1" class="zoom-anim-dialog mfp-hide property-pop">
							<div class="small-dialog-header">
								<h3>Ticket(s) Details</h3>
							</div>
							<section id="lotsData1">
								<ul class="list-group">
									<li class='list-group-item list-group-item-action'>Ticket(s) Owned:<?= $installmentResult5[0]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Used:<?= $installmentResult5[1]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Entrusted:<?= $installmentResult5[2]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Available:<?= $installmentResult5[3]; ?></li>
								</ul>
								<form style="height:100px;width:100%;display:flex;align-items:center;justify-content:space-between;flex-direction:column;padding:0;margin:0;margin-top:26px;" method="post" action="<?= base_url('myproperty') ?>" id="entrustBenoa">
									<div style="display:flex;align-items:center;justify-content:space-between;flex-direction:row;width:100%;">
										<p style="margin:0;padding:0;">Ticket(s) to Entrust:</p>
										<div class="row justify-content-center">
											<button type="button" id="decrementButton5" class="btn btn-outline-primary btn-sm">-</button>
											<input type="number" max="<?= $installmentResult5[3] ?>" oninput="validateInput(this)" id="numberInput5" name="numberInput5" value="0" class="text-center mr-2 ml-2" style="width:25%;">
											<input type="hidden" value="5" name="id_project5" />
											<button type="button" id="incrementButton5" class="btn btn-outline-primary btn-sm">+</button>
										</div>
									</div>
									<input disabled type="submit" class="btn btn-primary " data-toggle="button" value="Submit" id="tekanBenoa" />
								</form>
							</section>
						</div>

						<div class="col-sm-4">
							<a id="<?= $customerResult[1]->id ?>" href="#property-dialog-2" class="property_link entrustProperty">
								<img src="<?= $api_img . "Property4.jpg" ?>" alt="" class="img-fluid" style="filter: blur(8px);-webkit-filter: blur(8px);">
								<div class="wrapper">
									<img style="height:100px;width:100px;position:absolute;top:-70%;left:37%;" src="<?= $projectResult[1]->icon_web[0] ?>" />
									<h2>Royal Tulip Springhill</h2>
									<h2 style="margin-bottom:10px;">Jimbaran Bali</h2>
								</div>
							</a>
						</div>
						<div id="property-dialog-2" class="zoom-anim-dialog mfp-hide property-pop">
							<div class="small-dialog-header">
								<h3>Ticket(s) Details</h3>
							</div>
							<section id="lotsData2">
								<ul class="list-group">
									<li class='list-group-item list-group-item-action'>Ticket(s) Owned:<?= $installmentResult4[0]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Used:<?= $installmentResult4[1]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Entrusted:<?= $installmentResult4[2]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Available:<?= $installmentResult4[3]; ?></li>
								</ul>
								<form style="height:100px;width:100%;display:flex;align-items:center;justify-content:space-between;flex-direction:column;padding:0;margin:0;margin-top:26px;" method="post" action="<?= base_url('myproperty') ?>" id="entrustSH">
									<div style="display:flex;align-items:center;justify-content:space-between;flex-direction:row;width:100%;">
										<p style="margin:0;padding:0;">Ticket(s) to Entrust:</p>
										<div class="row justify-content-center">
											<button type="button" id="decrementButton4" class="btn btn-outline-primary btn-sm">-</button>
											<input type="number" max="<?= $installmentResult4[3] ?>" oninput="validateInput(this)" id="numberInput4" name="numberInput4" value="0" class="text-center mr-2 ml-2" style="width:25%;">
											<input type="hidden" value="4" name="id_project4" />
											<button type="button" id="incrementButton4" class="btn btn-outline-primary btn-sm">+</button>
										</div>
									</div>
									<input disabled type="submit" class="btn btn-primary " data-toggle="button" value="Submit" id="tekanSH" />
								</form>
							</section>
						</div>

						<div class="col-sm-4">
							<a id="<?= $customerResult[2]->id ?>" href="#property-dialog-3" class="property_link entrustProperty">
								<img src="<?= $api_img . "Property7.jpg" ?>" alt="" class="img-fluid" style="filter: blur(8px);-webkit-filter: blur(8px);">
								<div class="wrapper">
									<img style="height:100px;width:100px;position:absolute;top:-70%;left:37%;" src="<?= $projectResult[2]->icon_web[0] ?>" />
									<h2>Anagata</h2>
									<h2 style="margin-bottom:10px;">Canggu Bali</h2>
								</div>
							</a>
						</div>

						<div id="property-dialog-3" class="zoom-anim-dialog mfp-hide property-pop">
							<div class="small-dialog-header">
								<h3>Ticket(s) Details</h3>
							</div>
							<section id="lotsData3">
								<ul class="list-group">
									<li class='list-group-item list-group-item-action'>Ticket(s) Owned:<?= $installmentResult7[0]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Used:<?= $installmentResult7[1]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Entrusted:<?= $installmentResult7[2]; ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Available:<?= $installmentResult7[3]; ?></li>
								</ul>
								<form style="height:100px;width:100%;display:flex;align-items:center;justify-content:space-between;flex-direction:column;padding:0;margin:0;margin-top:26px;" method="post" action="<?= base_url('myproperty') ?>" id="entrustCanggu">
									<div style="display:flex;align-items:center;justify-content:space-between;flex-direction:row;width:100%;">
										<p style="margin:0;padding:0;">Ticket(s) to Entrust:</p>
										<div class="row justify-content-center">
											<button type="button" id="decrementButton7" class="btn btn-outline-primary btn-sm">-</button>
											<input type="number" max="<?= $installmentResult7[3] ?>" oninput="validateInput(this)" id="numberInput7" name="numberInput7" value="0" class="text-center mr-2 ml-2" style="width:25%;">
											<input type="hidden" value="7" name="id_project7" />
											<button type="button" id="incrementButton7" class="btn btn-outline-primary btn-sm">+</button>
										</div>
									</div>
									<input disabled type="submit" class="btn btn-primary " data-toggle="button" value="Submit" id="tekanCanggu" />
								</form>
							</section>
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
</main>