<?php
$api_img = $this->config->item('api_img');
?>
<section class="parallax-window" data-parallax="scroll" data-image-src="<?= safe_url($projectResult[0]->cover_property_web[0] ?? '') ?>" data-natural-width="1400" data-natural-height="470">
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
							<a id="<?= e($customerResult[0]->id ?? '') ?>" href="#property-dialog-1" class="property_link entrustProperty">
								<img src="<?= safe_url($api_img . "Property5.jpg") ?>" alt="" class="img-fluid" style="filter: blur(8px);-webkit-filter: blur(8px);">
								<div class="wrapper">
									<img style="height:100px;width:100px;position:absolute;top:-70%;left:37%;" src="<?= safe_url($projectResult[0]->icon_web[0] ?? '') ?>" />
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
									<li class='list-group-item list-group-item-action'>Ticket(s) Owned:<?= (int) ($installmentResult5[0] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Used:<?= (int) ($installmentResult5[1] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Entrusted:<?= (int) ($installmentResult5[2] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Available:<?= (int) ($installmentResult5[3] ?? 0); ?></li>
								</ul>
								<form style="height:100px;width:100%;display:flex;align-items:center;justify-content:space-between;flex-direction:column;padding:0;margin:0;margin-top:26px;" method="post" action="<?= base_url('myproperty') ?>" id="entrustBenoa">
									<?= csrf_field() ?>
									<div style="display:flex;align-items:center;justify-content:space-between;flex-direction:row;width:100%;">
										<p style="margin:0;padding:0;">Ticket(s) to Entrust:</p>
										<div class="row justify-content-center">
											<button type="button" id="decrementButton5" class="btn btn-outline-primary btn-sm">-</button>
											<input type="number" max="<?= (int) ($installmentResult5[3] ?? 0) ?>" oninput="validateInput(this)" id="numberInput5" name="numberInput5" value="0" class="text-center mx-2" style="width:25%;">
											<input type="hidden" value="5" name="id_project5" />
											<button type="button" id="incrementButton5" class="btn btn-outline-primary btn-sm">+</button>
										</div>
									</div>
									<input disabled type="submit" class="btn btn-primary " data-bs-toggle="button" value="Submit" id="tekanBenoa" />
								</form>
							</section>
						</div>

						<div class="col-sm-4">
							<a id="<?= e($customerResult[1]->id ?? '') ?>" href="#property-dialog-2" class="property_link entrustProperty">
								<img src="<?= safe_url($api_img . "Property4.jpg") ?>" alt="" class="img-fluid" style="filter: blur(8px);-webkit-filter: blur(8px);">
								<div class="wrapper">
									<img style="height:100px;width:100px;position:absolute;top:-70%;left:37%;" src="<?= safe_url($projectResult[1]->icon_web[0] ?? '') ?>" />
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
									<li class='list-group-item list-group-item-action'>Ticket(s) Owned:<?= (int) ($installmentResult4[0] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Used:<?= (int) ($installmentResult4[1] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Entrusted:<?= (int) ($installmentResult4[2] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Available:<?= (int) ($installmentResult4[3] ?? 0); ?></li>
								</ul>
								<form style="height:100px;width:100%;display:flex;align-items:center;justify-content:space-between;flex-direction:column;padding:0;margin:0;margin-top:26px;" method="post" action="<?= base_url('myproperty') ?>" id="entrustSH">
									<?= csrf_field() ?>
									<div style="display:flex;align-items:center;justify-content:space-between;flex-direction:row;width:100%;">
										<p style="margin:0;padding:0;">Ticket(s) to Entrust:</p>
										<div class="row justify-content-center">
											<button type="button" id="decrementButton4" class="btn btn-outline-primary btn-sm">-</button>
											<input type="number" max="<?= (int) ($installmentResult4[3] ?? 0) ?>" oninput="validateInput(this)" id="numberInput4" name="numberInput4" value="0" class="text-center mx-2" style="width:25%;">
											<input type="hidden" value="4" name="id_project4" />
											<button type="button" id="incrementButton4" class="btn btn-outline-primary btn-sm">+</button>
										</div>
									</div>
									<input disabled type="submit" class="btn btn-primary " data-bs-toggle="button" value="Submit" id="tekanSH" />
								</form>
							</section>
						</div>

						<div class="col-sm-4">
							<a id="<?= e($customerResult[2]->id ?? '') ?>" href="#property-dialog-3" class="property_link entrustProperty">
								<img src="<?= safe_url($api_img . "Property7.jpg") ?>" alt="" class="img-fluid" style="filter: blur(8px);-webkit-filter: blur(8px);">
								<div class="wrapper">
									<img style="height:100px;width:100px;position:absolute;top:-70%;left:37%;" src="<?= safe_url($projectResult[2]->icon_web[0] ?? '') ?>" />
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
									<li class='list-group-item list-group-item-action'>Ticket(s) Owned:<?= (int) ($installmentResult7[0] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Used:<?= (int) ($installmentResult7[1] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Entrusted:<?= (int) ($installmentResult7[2] ?? 0); ?></li>
									<li class='list-group-item list-group-item-action'>Ticket(s) Available:<?= (int) ($installmentResult7[3] ?? 0); ?></li>
								</ul>
								<form style="height:100px;width:100%;display:flex;align-items:center;justify-content:space-between;flex-direction:column;padding:0;margin:0;margin-top:26px;" method="post" action="<?= base_url('myproperty') ?>" id="entrustCanggu">
									<?= csrf_field() ?>
									<div style="display:flex;align-items:center;justify-content:space-between;flex-direction:row;width:100%;">
										<p style="margin:0;padding:0;">Ticket(s) to Entrust:</p>
										<div class="row justify-content-center">
											<button type="button" id="decrementButton7" class="btn btn-outline-primary btn-sm">-</button>
											<input type="number" max="<?= (int) ($installmentResult7[3] ?? 0) ?>" oninput="validateInput(this)" id="numberInput7" name="numberInput7" value="0" class="text-center mx-2" style="width:25%;">
											<input type="hidden" value="7" name="id_project7" />
											<button type="button" id="incrementButton7" class="btn btn-outline-primary btn-sm">+</button>
										</div>
									</div>
									<input disabled type="submit" class="btn btn-primary " data-bs-toggle="button" value="Submit" id="tekanCanggu" />
								</form>
							</section>
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<!-- Toast Notification -->
<style>
	.toast-notification {
		position: fixed;
		bottom: 15%;
		right: 20px;
		background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
		color: white;
		padding: 16px 24px;
		border-radius: 8px;
		box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
		z-index: 9999;
		display: none;
		align-items: center;
		gap: 12px;
		font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		font-size: 15px;
		animation: slideIn 0.4s ease-out;
		max-width: 350px;
	}
	.toast-notification.show {
		display: flex;
	}
	.toast-notification.hide {
		animation: slideOut 0.4s ease-in forwards;
	}
	.toast-notification .toast-icon {
		width: 24px;
		height: 24px;
		background: rgba(255, 255, 255, 0.2);
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
	}
	.toast-notification .toast-icon svg {
		width: 14px;
		height: 14px;
	}
	.toast-notification .toast-close {
		margin-left: auto;
		background: none;
		border: none;
		color: white;
		cursor: pointer;
		opacity: 0.8;
		padding: 0;
		font-size: 18px;
		line-height: 1;
	}
	.toast-notification .toast-close:hover {
		opacity: 1;
	}
	@keyframes slideIn {
		from {
			transform: translateX(100%);
			opacity: 0;
		}
		to {
			transform: translateX(0);
			opacity: 1;
		}
	}
	@keyframes slideOut {
		from {
			transform: translateX(0);
			opacity: 1;
		}
		to {
			transform: translateX(100%);
			opacity: 0;
		}
	}
</style>

<div id="entrustSuccessToast" class="toast-notification">
	<span class="toast-icon">
		<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
			<path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
		</svg>
	</span>
	<span>Ticket(s) entrusted successfully!</span>
	<button class="toast-close" onclick="closeToast()">&times;</button>
</div>

<script>
	function closeToast() {
		const toast = document.getElementById('entrustSuccessToast');
		toast.classList.add('hide');
		setTimeout(() => {
			toast.classList.remove('show', 'hide');
		}, 400);
	}

	// Check if URL contains success_entrust parameter
	document.addEventListener('DOMContentLoaded', function() {
		if (window.location.search.includes('success_entrust')) {
			const toast = document.getElementById('entrustSuccessToast');
			toast.classList.add('show');
			
			// Auto-hide after 4 seconds
			setTimeout(() => {
				closeToast();
			}, 4000);
			
			// Clean up URL without refreshing
			if (history.replaceState) {
				const cleanUrl = window.location.pathname;
				history.replaceState(null, '', cleanUrl);
			}
		}
	});
</script>