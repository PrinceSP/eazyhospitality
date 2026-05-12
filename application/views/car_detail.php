<main>
    <div class="container margin_60">
        <div class="row">
            <div class="col-lg-8">
                <div class="box_style_1">
                    <h3 class="inner">Review Your Selection</h3>
                    <div class="row">
                        <div class="col-md-4">
                            <img src="<?= $car_info->image ?? base_url('asset/img/villa.webp') ?>" alt="Car Image" class="img-fluid rounded">
                        </div>
                        <div class="col-md-8">
                            <h4><strong><?= $car_info->car_name ?></strong></h4>
                            <p><?= $car_info->year ?> <?= $car_info->fuel ?> - <?= $car_info->transmission ?>. Seating: <?= $car_info->seat_capacity ?></p>
                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <label><strong>Start Date</strong></label>
                                    <p><?= $search_params['date_start'] ?></p>
                                </div>
                                <div class="col-md-4">
                                    <label><strong>End Date</strong></label>
                                    <p><?= $search_params['date_end'] ?></p>
                                </div>
                                <div class="col-md-4">
                                    <label><strong>Duration</strong></label>
                                    <p><?= $price_data->night ?> Night(s)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="box_style_1">
                    <h3 class="inner">Your Details</h3>
                    <form id="booking_form" method="POST" action="<?= base_url('car_rental/create') ?>">
                        <input type="hidden" name="id_car" value="<?= $id_car ?>">
                        <input type="hidden" name="date_start" value="<?= $search_params['date_start'] ?>">
                        <input type="hidden" name="date_end" value="<?= $search_params['date_end'] ?>">
                        <input type="hidden" name="driver" value="<?= $search_params['driver'] ?? 1 ?>">
                        <input type="hidden" name="pickup_name" value="<?= $search_params['pickup_name'] ?>">
                        <input type="hidden" name="pickup_detail" value="<?= $search_params['pickup_detail'] ?>">
                        <input type="hidden" name="pickup_lat" value="<?= $search_params['pickup_lat'] ?>">
                        <input type="hidden" name="pickup_long" value="<?= $search_params['pickup_long'] ?>">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" name="customer_name_guest" value="<?= $this->session->userdata('customer_name') ?? '' ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" class="form-control" name="email_guest" value="<?= $this->session->userdata('email') ?? '' ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" name="phone_guest" value="<?= $this->session->userdata('phone_number') ?? '' ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ID Card / KTP</label>
                                    <input type="text" class="form-control" name="id_ktp_guest" value="<?= $this->session->userdata('ktp') ?? '' ?>" required>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h4 class="inner">Logistics</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pick-up Time</label>
                                    <input type="time" class="form-control" name="time" value="14:00" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Drop-off Location Name</label>
                                    <input type="text" class="form-control" name="dropoff_name" placeholder="Same as pickup or other" value="<?= $search_params['pickup_name'] ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Drop-off Detail Address</label>
                                    <textarea class="form-control" name="dropoff_detail" placeholder="Same as pickup or other" required><?= $search_params['pickup_detail'] ?></textarea>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="dropoff_lat" value="<?= $search_params['pickup_lat'] ?>">
                        <input type="hidden" name="dropoff_long" value="<?= $search_params['pickup_long'] ?>">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Notes (Optional)</label>
                                    <textarea class="form-control" name="notes" placeholder="e.g. 2 cabin luggage, special requests"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <aside class="col-lg-4">
                <div class="box_style_1">
                    <h3 class="inner">Price Summary</h3>
                    <table class="table table_summary">
                        <tbody>
                            <tr>
                                <td>Rental Fee (<?= $price_data->night ?>x)</td>
                                <td class="text-end"><?= number_format($price_data->price) ?></td>
                            </tr>
                            <?php if ($price_data->driver_price > 0): ?>
                            <tr>
                                <td>Driver Fee</td>
                                <td class="text-end"><?= number_format($price_data->driver_price) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Service Charge</td>
                                <td class="text-end"><?= number_format($price_data->service_charge) ?></td>
                            </tr>
                            <tr class="total">
                                <td>Total Cost</td>
                                <td class="text-end"><?= number_format($price_data->total) ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" onclick="document.getElementById('booking_form').submit();" class="btn_full">Confirm Booking</button>
                    <a class="btn_full_outline" href="<?= base_url('car_rental/search?'.http_build_query($search_params)) ?>"><i class="icon-left"></i> Back to Search</a>
                </div>
            </aside>
        </div>
    </div>
</main>
