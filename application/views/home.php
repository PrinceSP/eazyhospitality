 <?php
  $api_img = $this->config->item('api_img');
  $villaLocked = (bool) $this->config->item('villa_coming_soon');
  $villaCover = (isset($villa_project) && is_object($villa_project) && !empty($villa_project->cover_web[0]))
    ? (string) $villa_project->cover_web[0]
    : $api_img . 'Villa_1.jpg';
  $villaCardPhoto = (isset($villa_project) && is_object($villa_project) && !empty($villa_project->photo_web[0]))
    ? (string) $villa_project->photo_web[0]
    : $api_img . 'Anagata Villa_560x480.jpg';
  $villaIcon = (isset($villa_project) && is_object($villa_project) && !empty($villa_project->icon_web[0]))
    ? (string) $villa_project->icon_web[0]
    : $api_img . 'Icon8.png';
  $tnc = $this->session->userdata("tnc");
  $tncDisplay = $tnc == "0" ? "display:flex;" : "display:none;";
  $freeTickets = [
    "Pemesanan kamar menggunakan tiket menginap gratis harus dilakukan paling lambat 7 hari sebelum tanggal yang dipilih untuk low season dan 21 hari untuk peak season",
    "Apabila tiket menginap gratis masih tersedia sesuai data anggota, maka pesanan akan terkonfirmasi",
    "Apabila jumlah tiket menginap gratis yang akan digunakan kurang dari jumlah malam menginap yang dipilih, maka anggota dapat melanjutkan pemesanan dengan menggunakan Hak Diskon dan melakukan pembayaran secara non-tunai",
    "Jumlah keanggotaan yang dimiliki sama dengan jumlah maksimum kamar yang akan dipakai secara bersamaan jika menggunakan tiket menginap gratis",
    "Tiket menginap gratis dan Hak Diskon dapat digunakan secara bersamaan",
    "Tiket menginap gratis akan secara otomatis diperbaharui setiap tahunnya sesuai kepemilikan tiket menginap anggota",
    "Tiket menginap gratis tahun berjalan tidak bisa di akumulasi di tahun berikutnya",
  ];
  ?>

 <div id="carousel-home">
   <div class="owl-carousel owl-theme">
     <div class="owl-slide cover" style="background-image:url(<?= base_url('asset/img/Banner_Eazy_Rental.webp') ?>);">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.25)">
       </div>
     </div>
     <div class="owl-slide cover" style="background-image:url(<?= htmlspecialchars($villaCover, ENT_QUOTES, 'UTF-8') ?>);">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.45)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <img class="royalTulip" src="<?= base_url('asset/img/Anagata-Villa-Logo-Putih.webp') ?>" alt="Anagata Villa" loading="lazy" decoding="async" height="165" width="165" />
                 <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Anagata Villa Tanah Lot Bali</h2>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
     <div class="owl-slide cover" style="background-image:url(<?= $api_img ?>Cover5.jpg )">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <img class="royalTulip" src="<?= $api_img ?>Icon5.png" alt="Anagata Tanjung Benoa Bali" loading="lazy" decoding="async" height="165" width="165" />
                 <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Anagata Tanjung Benoa Bali</h2>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
     <div class="owl-slide cover" style="background-image:url(<?= $api_img ?>Cover4.jpg )">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <img class="royalTulip" src="<?= $api_img ?>Icon4.png" alt="Royal Tulip Springhill Jimbaran Bali" loading="lazy" decoding="async" height="165" width="165" />
                 <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Royal Tulip Springhill Jimbaran Bali</h2>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
     <div class="owl-slide cover" style="background-image:url(<?= $api_img ?>Cover7.jpg )">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <img class="royalTulip" src="<?= $api_img ?>Icon7.png" alt="Anagata Canggu Bali" loading="lazy" decoding="async" height="165" width="165" />
                 <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Anagata Canggu Bali</h2>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
   </div>
   <main>
     <div id="hotels" class="container margin_60">
       <div class="main_title">
         <h2>Choose Your <span>Hotel</span></h2>
       </div>
       <div class="row small-gutters categories_grid home-entry-grid">
         <div class="col-sm-12 col-md-12">
           <!-- Row 1: 3 Hotel Entry Points -->
           <div class="row small-gutters mt-md-0 mt-sm-2">
             <?php
              $hotelMetaById = [
                '5' => ['name' => 'Anagata', 'desc' => 'Tanjung Benoa Bali', 'banner' => 'Lavaya', 'icon_size' => 80],
                '4' => ['name' => 'Royal Tulip Springhill', 'desc' => 'Jimbaran Bali', 'banner' => 'Royal Tulip', 'icon_size' => 100],
                '7' => ['name' => 'Anagata', 'desc' => 'Canggu Bali', 'banner' => 'Tamora', 'icon_size' => 80],
              ];

              foreach (($project ?? []) as $hotel) {
                if (!is_object($hotel)) {
                  continue;
                }
                $projId = (string) ($hotel->id ?? '');
                $projNameFull = (string) ($hotel->name ?? '');
                if ($projId === '8' || stripos($projNameFull, 'villa') !== false) {
                  continue;
                }

                $meta = $hotelMetaById[$projId] ?? [
                  'name'      => $projNameFull !== '' ? $projNameFull : 'Hotel',
                  'desc'      => '',
                  'banner'    => '',
                  'icon_size' => 80,
                ];

                $iconSrc = (isset($hotel->icon_web) && is_array($hotel->icon_web) && !empty($hotel->icon_web[0]))
                  ? (string) $hotel->icon_web[0]
                  : '';
                $logoHtml = $iconSrc !== ''
                  ? '<div class="entry-card-logo"><img style="height:' . (int) $meta['icon_size'] . 'px;width:' . (int) $meta['icon_size'] . 'px;" src="' . htmlspecialchars($iconSrc, ENT_QUOTES, 'UTF-8') . '" alt="" loading="lazy" decoding="async" /></div>'
                  : '';

                $cardPhoto = $meta['banner'] !== ''
                  ? $api_img . $meta['banner'] . '_560x480.jpg'
                  : ((isset($hotel->cover_web) && is_array($hotel->cover_web) && !empty($hotel->cover_web[0])) ? (string) $hotel->cover_web[0] : base_url('asset/img/villa.webp'));

                echo '
              <div class="col-sm-4">
                <a class="home-entry-card" href="' . base_url('cek/index/' . rawurlencode($projId)) . '">
                  <img src="' . htmlspecialchars($cardPhoto, ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars(trim($meta['name'] . ' ' . $meta['desc']), ENT_QUOTES, 'UTF-8') . '" class="img-fluid entry-card-bg" loading="lazy" decoding="async">
                  ' . $logoHtml . '
                  <div class="wrapper">
                    <h2>' . htmlspecialchars($meta['name'], ENT_QUOTES, 'UTF-8') . '</h2>
                    <h2 style="margin-bottom:10px;">' . htmlspecialchars($meta['desc'], ENT_QUOTES, 'UTF-8') . '</h2>
                  </div>
                </a>
              </div>
            ';
              }
              ?>
           </div>

           <!-- Row 2: Car Rental, Anagata Villa (Coming Soon), and Stego (Coming Soon) -->
           <div class="row small-gutters home-entry-row-secondary">
             <div class="col-sm-4">
               <a class="home-entry-card home-entry-card-car" href="<?= base_url('car_rental') ?>" aria-label="Car Rental — Explore Bali">
                 <img src="<?= base_url('rentcar/car_rent_herobg.webp') ?>" alt="Eazy Car Rental Bali" class="img-fluid entry-card-bg" loading="lazy" decoding="async">
                 <div class="entry-card-logo entry-card-logo-emblem" aria-hidden="true">
                   <i class="bi bi-car-front-fill entry-emblem-icon"></i>
                   <span class="entry-emblem-title">EAZY RENTAL</span>
                   <span class="entry-emblem-sub">BALI</span>
                 </div>
                 <div class="wrapper">
                   <h2>Car Rental</h2>
                   <h2 style="margin-bottom:10px;">Explore Bali</h2>
                 </div>
               </a>
             </div>

             <div id="anagata-villa" class="col-sm-4">
               <?php if ($villaLocked): ?>
                 <div class="home-entry-card entry-card-locked" role="region" aria-label="Anagata Villa Tanah Lot Bali — Coming Soon, not yet available" aria-disabled="true">
                   <img src="<?= htmlspecialchars($villaCardPhoto, ENT_QUOTES, 'UTF-8') ?>" alt="Anagata Villa Tanah Lot Bali upcoming project preview" class="img-fluid entry-card-bg entry-card-bg-blurred" loading="lazy" decoding="async">
                   <div class="entry-card-locked-veil" aria-hidden="true"></div>
                   <div class="entry-card-locked-center" aria-hidden="true">
                     <span class="entry-card-locked-badge">
                       <i class="bi bi-lock-fill"></i> Coming Soon
                     </span>
                   </div>
                   <div class="wrapper">
                     <h2>Anagata Villa</h2>
                     <h2 style="margin-bottom:10px;">Tanah Lot Bali</h2>
                   </div>
                 </div>
               <?php else: ?>
                 <a class="home-entry-card" href="<?= base_url('villa') ?>" aria-label="Anagata Villa Tanah Lot Bali">
                   <img src="<?= htmlspecialchars($villaCardPhoto, ENT_QUOTES, 'UTF-8') ?>" alt="Anagata Villa Tanah Lot Bali" class="img-fluid entry-card-bg" loading="lazy" decoding="async">
                   <?php if ($villaIcon !== ''): ?>
                     <div class="entry-card-logo">
                       <img class="entry-card-logo-villa" src="<?= htmlspecialchars($villaIcon, ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy" decoding="async" />
                     </div>
                   <?php endif; ?>
                   <div class="wrapper">
                     <h2>Anagata Villa</h2>
                     <h2 style="margin-bottom:10px;">Tanah Lot Bali</h2>
                   </div>
                 </a>
               <?php endif; ?>
             </div>

             <div class="col-sm-4">
               <div class="home-entry-card entry-card-locked" role="region" aria-label="Stego — Coming Soon, not yet available" aria-disabled="true">
                 <img src="<?= base_url('asset/img/bg_login.webp') ?>" alt="Stego upcoming project preview" class="img-fluid entry-card-bg entry-card-bg-blurred" loading="lazy" decoding="async">
                 <div class="entry-card-locked-veil" aria-hidden="true"></div>
                 <div class="entry-card-locked-center" aria-hidden="true">
                   <span class="entry-card-locked-badge">
                     <i class="bi bi-lock-fill"></i> Coming Soon
                   </span>
                 </div>
                 <div class="wrapper">
                   <h2>Stego</h2>
                   <h2 style="margin-bottom:10px;">New Project</h2>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>

     <div id="bali" class="white_bg">
       <div class="container margin_60">
         <div class="main_title">
           <h2>Discover <span>More</span> with Us</h2>
           <p>Explore exciting highlights, special features, and inspiring experiences from our
             destinations in Bali.</p>
         </div>

         <button class="banner_2" type="button" name="button">
           <div class="wrapper d-flex align-items-center opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.3)" style="background-image: url('<?= base_url('asset/img/banner-bawah-resto.webp') ?>');background-position:center;background-size:cover;">
           </div>
         </button>
       </div>
     </div>

     <div id="eazy" class="container margin_60">
       <div class="main_title">
         <h2>EAZY HOSPITALITY'S <span>Top</span> Videos</h2>
         <p>Click to access and experience our main chambers and focal points.</p>
       </div>

       <div class="owl-carousel owl-theme list_carousel add_bottom_30">
         <?php
          $projectVideos = array(array("asset/videos/ASuite.mp4", "Anagata Suite"), array("asset/videos/FSuite.mp4", "Family Suite"), array("asset/videos/Lobby.mp4", "Lobby"), array("asset/videos/Premium.mp4", "Premium Room"), array("asset/videos/Swimpool.mp4", "Swimming Pool"), array("asset/videos/Units.mp4", "Anagata's Rooms"));
          for ($i = 0; $i < count($projectVideos); $i++) {
            echo '
        <div class="item">
          <div class="hotel_container">
            <div class="ribbon_3 popular"><span>Featured</span></div>
            <video width="320" height="240" controls controlsList="nodownload" preload="none" playsinline class="lazy-home-video">
              <source src="' . base_url($projectVideos[$i][0]) . '" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <div class="hotel_title">
              <h3>
                <strong>' . $projectVideos[$i][1] . '</strong>
              </h3>
            </div>
          </div>
        </div>
        ';
          }
          ?>
       </div>

       <p class="text-center nopadding">
         <a href="#hotels" class="btn_1">View all Hotels</a>
       </p>
     </div>



     <div class="container margin_60">
       <div class="main_title">
         <h2>Latest <span>NEWSLETTER</span> </h2>
       </div>

       <div class="row">
         <div class="col-lg-6">
           <a class="box_news" href="<?= base_url('asset/img/newsletter/pdf/juli.pdf') ?>">
             <figure><img src="<?= base_url('asset/img/newsletter/img/juli.jpeg') ?>" alt="" loading="lazy" decoding="async">
             </figure>
             <h4 class="font-weight-bold">Menguak Keindahan yang Terlupakan</h4>
             <p>Pantai Tegal Wangi, sebuah surga tersembunyi di Bali yang sering kali luput dari pandangan wisatawan, namun begitu dikagumi oleh penduduk setempat.</p>
           </a>
         </div>
         <div class="col-lg-6">
           <a class="box_news" href="<?= base_url('asset/img/newsletter/pdf/august.pdf') ?>">
             <figure><img src="<?= base_url('asset/img/newsletter/img/august.jpeg') ?>" alt="" loading="lazy" decoding="async">
             </figure>
             <h4 class="font-weight-bold">Kemegahan Budaya Bali Sambut Hari Kemerdekaan RI</h4>
             <p>Perayaan Hari Kemerdekaan Republik Indonesia yang ke-79 dirayakan dengan penuh seman- gat hingga ke berbagai pelosok daerah, termasuk di Bali.</p>
           </a>
         </div>
       </div>
     </div>
   </main>
   <div id="tncModal" class="modal" style=<?= $tncDisplay ?>>
     <div class="modal-content">
       <div class="modal-header" style="position:sticky;">
         <h3 class="modal-title">Member's Terms and Condition</h3>
         <!-- <span id="tncClose" class="cross-stand-alone"></span> -->
       </div>
       <div class="modal-body-custom" style="min-height:400px;height:500px;max-height:600px;display:flex;flex-direction:column;margin:20px;">
         <h4>Syarat dan Ketentuan Booking Kamar menggunakan Tiket Menginap Gratis</h4>
         <ul>
           <?php
            for ($i = 0; $i < count($freeTickets); $i++) {
              echo '
            <li>' . $freeTickets[$i] . '</li>
           ';
            }
            ?>
         </ul>

         <h4>Syarat dan Ketentuan Booking Kamar menggunakan Hak Diskon</h4>
         <ul>
           <li>Hak Diskon dan tiket menginap gratis dapat digunakan secara bersamaan</li>
           <li>Hak Diskon dapat digunakan terpisah dari penggunaan tiket menginap gratis</li>
           <li>Hak Diskon dapat digunakan tergantung dari ketersediaan kamar dari hotel yang dipilih</li>
           <li>Jumlah keanggotaan yang dimiliki sama dengan jumlah maksimum kamar yang akan dipakai secara bersamaan dengan menggunakan Hak Diskon</li>
           <li>Apabila tiket menginap gratis sudah habis, saat anggota melakukan pemesanan di tahun yang sama maka anggota dapat melakukan pemesanan menggunakan Hak Diskon dengan potongan harga dari publish rate antara 30% – 70% (EAZY PROPERTY) dan 50% (HOTBIZ)</li>
           <li>Besaran diskon untuk anggota tergantung dari tingkat hunian saat anggota melakukan pemesanan, apabila saat peak season maka diskon maksimal adalah 30%, apabila low season maka diskon maksimal adalah 70%, dan persentase akan selalu menyesuaikan dari tingkat hunian.</li>
           <li>Semua pembayaran dilakukan secara non-tunai</li>
         </ul>

         <h4>Syarat dan Ketentuan pemesanan kamar saat Peak Season</h4>
         <ul>
           <li>EAZY PROPERTY: Untuk pemesanan kamar saat peak season, Anda akan dikenakan biaya tambahan sebesar Rp. 300.000,-/kamar/malam.</li>
           <li>HOTBIZ: Untuk menggunakan tiket menginap saat peak season, Anda akan dikenakan biaya tambahan sebesar Rp. 250.000,-/kamar/malam.</li>
         </ul>

         <h4>Syarat dan Ketentuan pemesanan kamar tipe Family Suite pada Program HOTBIZ</h4>
         <ul>
           <li>Untuk pemilihan kamar dengan tipe Family Suite, akan dikenakan biaya tambahan sebesar Rp. 750.000,-/malam yang harus dibayarkan pada saat melakukan booking.</li>
         </ul>

         <h4>Syarat dan Ketentuan Titip Kelola Tiket Menginap Gratis</h4>
         <ul>
           <li>Yang dapat di titip kelolakan hanya tiket menginap gratis sesuai dengan jumlah keanggotaan yang dimiliki.</li>
           <li>Anggota bisa menitip kelolakan semua atau sebagian tiket menginap gratisnya melalui aplikasi maupun situs.</li>
           <li>Semua titip kelola hanya bisa dilakukan melalui aplikasi Eazy Property maupun situs www.eazyhospitality.com.</li>
           <li>Titip kelola dilakukan secara tahunan.</li>
           <li>Batas waktu pemberitahuan titip kelola sampai dengan tanggal 31 Januari setiap tahun nya.</li>
           <li>Pengelolaan tiket menginap gratis yang telah dititipkan adalah 11 bulan terhitung dari tanggal 1 Februari hingga 31 Desember setiap tahunnya.</li>
           <li>Laporan titip kelola akan di informasikan maksimal 21 hari kerja setelah tutup buku.</li>
           <li>Hasil titip kelola akan diberikan ke rekening anggota yang telah terdaftar maksimal 21 hari kerja setelah laporan titip kelola terbit.</li>
         </ul>

         <h4>Kebijakan Perubahan Tanggal Menginap</h4>
         <ul>
           <li>Perubahan tanggal menginap dapat dilakukan maksimal 48 jam sebelum waktu check-in.</li>
           <li>Tanggal perubahan pemesanan yang baru apabila menggunakan tiket menginap gratis, mengikuti ketentuan poin 1.</li>
           <li>Perubahan pemesanan kamar ke harga yang lebih tinggi, maka ada penambahan biaya dari selisih harga kamar.</li>
           <li>Perubahan pemesanan kamar ke harga yang lebih rendah, maka tidak ada pengembalian selisih dari harga kamar.</li>
         </ul>

         <h4>Kebijakan Pembatalan Menginap</h4>
         <ul>
           <li>Pemesanan kamar menggunakan Tiket Menginap Gratis tidak dapat dibatalkan.</li>
           <li>Pemesanan kamar menggunakan Hak Diskon apabila dibatalkan lebih dari kurun waktu 48 jam sebelum waktu check-in akan dipotong biaya sebesar 20%.</li>
           <li>Pemesanan kamar menggunakan Hak Diskon apabila dibatalkan dalam kurun waktu 48 jam sebelum waktu check-in akan dipotong biaya sebesar 50%.</li>
           <li>Pemesanan kamar menggunakan Hak Diskon apabila dibatalkan dalam kurun waktu 24 jam sebelum waktu check-in, dianggap sudah terpakai.</li>
           <li>Segala sesuatu yang berhubungan dengan pihak ketiga merupakan tanggung jawab anggota.</li>
         </ul>
         <form id="tncSubmit" action="<?= base_url() ?>" method="post" style="display:flex;flex-direction:column;align-items:center;">
           <label class="mx-auto mt-2">
             <input type="checkbox" id="acceptTnC" name="tncVal" value="0">
             I have read and accepted the Terms and Conditions
           </label>
           <button id="agreeBtn" type="submit" name="button" class="btn btn-success mb-2 mx-auto" disabled>I Agree</button>
         </form>
       </div>
     </div>
   </div>
 </div>