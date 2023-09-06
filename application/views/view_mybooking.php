	<main>
    <section id="hero" class="login">
    	<div class="container">
        	<div class="row justify-content-center">
            	<div class="col-lg-12 col-md-12 col-sm-12">
					<div id="login" style="margin-top: 100px">
					<?php
/*print "<pre>";	print_r($this->session->userdata());	print "</pre><hr/>";
print "<pre>";	print_r($profile);	print "</pre>";
*/
					if($this->session->userdata('token') != "")
					{
					?>
							<h6><strong>My Booking</strong></h6>
							<hr/>
							<div class="row">
								<div class="col-sm-12">
								<?php
								for($i=0; $i < count($room); $i++)
								{
									echo '
										<div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn;">
											<div class="row">
												<div class="col-lg-3 col-md-3">
													<div class="img_list">
														<a href=""><img src="'.$room[$i]->room_photo[0].'" alt="Image"></a>
													</div>
												</div>
												<div class="col-lg-6 col-md-6">
													<div class="tour_list_desc">
														<br/><br/><br/>
														<h3><strong>'.$room[$i]->room_type.'</strong></h3>
														<p>'.$room[$i]->room_type.'</p>
													</div>
												</div>
												<div class="col-lg-3 col-md-3">
												
													<div class="price_list">
														<div>
															<table class="table" style="font-size: 12px; text-align: left">
																<tbody>
																	<tr>
																		<td>Check in</td>
																		<td>:</td>
																		<td>10 October 2022</td>
																	</tr>
																	<tr>
																		<td>Check out</td>
																		<td>:</td>
																		<td>11 October 2022</td>
																	</tr>

																</tbody>
															</table>

														</div>
													</div>
												</div>
											</div>
										</div>

									';
								}
								?>

								</div>
							</div>

					<?php } ?>
					

					</div>
					
                </div>
            </div>
        </div>
    </section>
	</main><!-- End main -->
