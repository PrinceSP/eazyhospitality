<?php
$modeLabels = [1 => 'Airport Transfer', 2 => 'Rent with Driver', 3 => 'Rent without Driver'];
$modeLabel = $modeLabels[$mode] ?? 'Rent with Driver';
$modeBadgeColor = ($mode == 1) ? '#17a2b8' : (($mode == 2) ? '#28a745' : '#ffc107');
?>

<main>
    <div class="container margin_60">
        <div class="row">
            <!-- Left Column: Car Details -->
            <div class="col-lg-8">
                <!-- Car Overview Card -->
                <div class="box_style_1">
                    <div class="row">
                        <div class="col-md-5">
                            <?php
                            $cardThumb = '';
                            if (isset($car_info->photo) && is_array($car_info->photo)) {
                                foreach ($car_info->photo as $img) {
                                    if (preg_match('/_6\.(jpg|jpeg|png|webp)$/i', $img)) {
                                        $cardThumb = $img;
                                        break;
                                    }
                                }
                                if (!$cardThumb && !empty($car_info->photo)) {
                                    $cardThumb = $car_info->photo[0];
                                }
                            }
                            if (!$cardThumb) {
                                $cardThumb = $car_info->image ?? base_url('asset/img/villa.webp');
                            }
                            ?>
                            <img src="<?= $cardThumb ?>" alt="<?= $car_info->car_name ?>" class="img-fluid rounded" style="width:100%; object-fit:cover;">
                        </div>
                        <div class="col-md-7">
                            <span class="badge" style="background-color: <?= $modeBadgeColor ?>; color: #fff; padding: 5px 12px; border-radius: 3px; font-size: 12px; margin-bottom: 10px; display: inline-block;">
                                <?= $modeLabel ?>
                            </span>
                            <h3 style="margin-top: 5px;"><strong><?= $car_info->car_name ?></strong></h3>
                            <div class="row" style="margin-top: 15px;">
                                <div class="col-6">
                                    <p style="margin-bottom: 5px;"><i class="icon_set_1_icon-70" style="margin-right: 5px;"></i> <strong>Seats:</strong> <?= $car_info->seat_capacity ?? '5' ?></p>
                                    <p style="margin-bottom: 5px;"><i class="icon_set_1_icon-21" style="margin-right: 5px;"></i> <strong>Transmission:</strong> <?= $car_info->transmission ?? 'Automatic' ?></p>
                                </div>
                                <div class="col-6">
                                    <p style="margin-bottom: 5px;"><strong>Fuel:</strong> <?= $car_info->fuel ?? '-' ?></p>
                                    <p style="margin-bottom: 5px;"><strong>Year:</strong> <?= $car_info->year ?? '-' ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service Includes -->
                <div class="box_style_1">
                    <h4 class="inner" style="display:flex;align-items:center;gap:8px;">
                        <span style="color:#28a745;font-size:20px;">✓</span> Service Includes
                    </h4>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                            <img src="<?= base_url() ?>rentcar/svgs/fuels.svg" alt="" width="20" height="20" aria-hidden="true"> Fuel Charges
                        </li>
                        <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                            <img src="<?= base_url() ?>rentcar/svgs/car.svg" alt="" width="20" height="20" aria-hidden="true"> Car
                        </li>
                        <?php if ($mode != 3): ?>
                            <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                                <img src="<?= base_url() ?>rentcar/svgs/driver.svg" alt="" width="20" height="20" aria-hidden="true"> Driver
                            </li>
                        <?php endif; ?>
                        <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                            <img src="<?= base_url() ?>rentcar/svgs/pickup.svg" alt="" width="20" height="20" aria-hidden="true"> Pickup according to location
                        </li>
                        <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                            <img src="<?= base_url() ?>rentcar/svgs/taxes.svg" alt="" width="20" height="20" aria-hidden="true"> Taxes
                        </li>
                        <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                            <img src="<?= base_url() ?>rentcar/svgs/free_pickup_dropoff.svg" alt="" width="20" height="20" aria-hidden="true"> Free pickup/drop-off in Area
                        </li>
                    </ul>
                </div>

                <!-- Service Excludes -->
                <div class="box_style_1">
                    <h4 class="inner" style="display:flex;align-items:center;gap:8px;">
                        <span style="color:#dc3545;font-size:20px;">✕</span> Service Excludes
                    </h4>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                            <img src="<?= base_url() ?>rentcar/svgs/parking.svg" alt="" width="20" height="20" aria-hidden="true"> Parking fees
                        </li>
                        <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                            <img src="<?= base_url() ?>rentcar/svgs/toll.svg" alt="" width="20" height="20" aria-hidden="true"> Toll fees
                        </li>
                        <?php if ($mode == 2): ?>
                            <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                                <img src="<?= base_url() ?>rentcar/svgs/driver_meal.svg" alt="" width="20" height="20" aria-hidden="true"> Driver's meals
                            </li>
                            <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                                <img src="<?= base_url() ?>rentcar/svgs/overtime.svg" alt="" width="20" height="20" aria-hidden="true"> Overtime charges
                            </li>
                            <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                                <img src="<?= base_url() ?>rentcar/svgs/ticket_entrance.svg" alt="" width="20" height="20" aria-hidden="true"> Entrance tickets
                            </li>
                            <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                                <img src="<?= base_url() ?>rentcar/svgs/tip.svg" alt="" width="20" height="20" aria-hidden="true"> Tip
                            </li>
                        <?php elseif ($mode == 3): ?>
                            <li style="padding: 8px 0; display:flex; align-items:center; gap:10px;">
                                <img src="<?= base_url() ?>rentcar/svgs/driver.svg" alt="" width="20" height="20" aria-hidden="true"> Driver
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Rent Policy Accordion -->
                <div class="box_style_1">
                    <h4 class="inner" style="cursor: pointer;" onclick="toggleAccordion('rentPolicy')">
                        <i class="icon-doc" style="margin-right: 8px;"></i>Rental Policy
                        <span style="float:right; font-size: 14px;" id="rentPolicyIcon">▼</span>
                    </h4>
                    <div id="rentPolicy" style="display: none; padding-top: 10px;">
                        <?php if ($mode == 2): ?>
                            <ul>
                                <li>Rental duration per day is <strong>12 hours</strong></li>
                                <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                                <li>If overtime exceeds 6 hours, a full day's charge applies</li>
                                <li>Driver accommodation costs <strong>Rp 150,000 per night</strong> (if vehicle and driver are used past 23:59 WITA)</li>
                            </ul>
                        <?php elseif ($mode == 3): ?>
                            <ul>
                                <li>Rental duration per day is <strong>24 hours</strong></li>
                                <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                                <li>If overtime exceeds 6 hours, a full day's charge applies</li>
                            </ul>
                        <?php else: ?>
                            <ul>
                                <li>Airport transfer service with driver</li>
                                <li>One-way transfer only</li>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Cancellation Policy Accordion -->
                <div class="box_style_1">
                    <h4 class="inner" style="cursor: pointer;" onclick="toggleAccordion('cancelPolicy')">
                        <i class="icon-info-circled" style="margin-right: 8px;"></i>Cancellation Policy
                        <span style="float:right; font-size: 14px;" id="cancelPolicyIcon">▼</span>
                    </h4>
                    <div id="cancelPolicy" style="display: none; padding-top: 10px;">
                        <ul>
                            <li>Cancellations submitted <strong>more than 48 hours</strong> before pick-up: <strong>100% refund</strong></li>
                            <li>Cancellations submitted <strong>within 48 to 24 hours</strong> before pick-up: <strong>75% refund</strong></li>
                            <li>Cancellations submitted <strong>within 24 to 6 hours</strong> before pick-up: <strong>50% refund</strong></li>
                            <li>Cancellations submitted <strong>less than 6 hours</strong> before pick-up: <strong>no refund</strong></li>
                            <li>No refunds during high season dates (H-7 to H+7 of Christmas, New Year, and Eid holidays)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Column: Price & Zone -->
            <aside class="col-lg-4">
                <!-- Price Detail Box -->
                <div class="box_style_1">
                    <h3 class="inner">Price Detail</h3>
                    <table class="table table_summary">
                        <tbody>
                            <tr>
                                <td><?= $price_data->night ?? 1 ?> day(s) x 1 unit</td>
                                <td class="text-end">Rp <?= number_format($price_data->price ?? 0, 0, ',', '.') ?></td>
                            </tr>
                            <?php if (isset($price_data->driver_price) && $price_data->driver_price > 0): ?>
                                <tr>
                                    <td>Driver and Fuel</td>
                                    <td class="text-end">Rp <?= number_format($price_data->driver_price, 0, ',', '.') ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Taxes</td>
                                <td class="text-end">Included</td>
                            </tr>
                            <tr>
                                <td>Service Fee</td>
                                <td class="text-end">Rp <?= number_format($price_data->service_charge ?? 0, 0, ',', '.') ?></td>
                            </tr>
                            <tr class="total">
                                <td><strong>Total</strong></td>
                                <td class="text-end"><strong>Rp <?= number_format($price_data->total ?? 0, 0, ',', '.') ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                    <a href="<?= base_url('car_rental/booking_step1') ?>" class="btn_full" style="text-align:center;">Continue</a>
                    <a class="btn_full_outline" href="<?= base_url('car_rental/search?' . http_build_query($search_params)) ?>"><i class="icon-right"></i> Back to Search</a>
                </div>

                <!-- Rental Zone Area -->
                <div class="box_style_1">
                    <h3 class="inner">Rental Zone Area</h3>
                    <div style="padding: 10px 0;">
                        <img src="<?= base_url() ?>rentcar/baliZone.jpeg" alt="Bali rental zone map — click to enlarge" class="img-fluid rounded" style="width:100%; margin-bottom:15px; cursor:pointer;" onclick="openZoneModal()" role="button" tabindex="0" aria-label="View full size zone map" onkeydown="if(event.key==='Enter')openZoneModal()">
                        <h6><strong>Inside Town</strong></h6>
                        <ul style="font-size: 13px; padding-left: 18px;">
                            <li>Kuta</li>
                            <li>Seminyak</li>
                            <li>Legian</li>
                            <li>Canggu</li>
                            <li>Denpasar</li>
                            <li>Sanur</li>
                            <li>Nusa Dua</li>
                            <li>Jimbaran</li>
                            <li>Uluwatu</li>
                        </ul>
                        <hr>
                        <h6><strong>Outside Town</strong></h6>
                        <ul style="font-size: 13px; padding-left: 18px;">
                            <li>Ubud</li>
                            <li>Tanah Lot</li>
                            <li>Bedugul</li>
                            <li>Kintamani</li>
                            <li>Lovina</li>
                            <li>Amed</li>
                            <li>Candidasa</li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<!-- Zone Map Modal -->
<div id="zoneMapModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; z-index:9999; background:rgba(0,0,0,0.75); align-items:center; justify-content:center;" onclick="closeZoneModal()" role="dialog" aria-modal="true" aria-label="Bali rental zone map">
    <div style="position:relative; max-width:90%; max-height:90%;" onclick="event.stopPropagation()">
        <button onclick="closeZoneModal()" aria-label="Close zone map" style="position:absolute; top:-12px; right:-12px; width:36px; height:36px; border-radius:50%; border:none; background:#fff; color:#333; font-size:20px; cursor:pointer; box-shadow:0 2px 8px rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center; z-index:10;">✕</button>
        <img src="<?= base_url() ?>rentcar/baliZone.jpeg" alt="Bali rental zone map full size" style="max-width:100%; max-height:85vh; border-radius:8px; box-shadow:0 4px 20px rgba(0,0,0,0.4);">
    </div>
</div>

<script>
    function toggleAccordion(id) {
        var el = document.getElementById(id);
        var icon = document.getElementById(id + 'Icon');
        if (el.style.display === 'none') {
            el.style.display = 'block';
            icon.textContent = '▲';
        } else {
            el.style.display = 'none';
            icon.textContent = '▼';
        }
    }

    function openZoneModal() {
        var modal = document.getElementById('zoneMapModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        modal.querySelector('button').focus();
    }

    function closeZoneModal() {
        document.getElementById('zoneMapModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeZoneModal();
    });
</script>