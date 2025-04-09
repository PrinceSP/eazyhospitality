 <?php
  $api_img = $this->config->item('api_img');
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
     <div class="owl-slide cover" style="background-image:url(asset/img/villa.jpg);">
     </div>
     <div id="coverWeb" class="owl-slide cover">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <div class="row">
                   <img id="coverZeroLogo1" style="height:125px;width:125px;position:absolute;top:1%;left:40%;" src="<?= base_url() ?>/asset/img/Eazy_Property_1x1.png" />
                   <img id="coverZeroLogo2" style="height:125px;width:125px;position:absolute;top:1%;left:50%;" src="<?= base_url() ?>/asset/img/Hotbiz_1x1.png" />
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
     <div class="owl-slide cover" style="background-image:url(http://admin.eazyproperty.co.id/images/project/Cover5.jpg )">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <img class="royalTulip" src="http://admin.eazyproperty.co.id/images/project/Icon5.png" />
                 <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Anagata Tanjung Benoa Bali</h2>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
     <div class="owl-slide cover" style="background-image:url(http://admin.eazyproperty.co.id/images/project/Cover4.jpg )">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <img class="royalTulip" src="http://admin.eazyproperty.co.id/images/project/Icon4.png" />
                 <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Royal Tulip Springhill Jimbaran Bali</h2>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
     <div class="owl-slide cover" style="background-image:url(http://admin.eazyproperty.co.id/images/project/Cover7.jpg )">
       <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
         <div class="container">
           <div class="row justify-content-center justify-content-md-start">
             <div class="col-lg-12 static">
               <div class="slide-text text-center white">
                 <img class="royalTulip" src="http://admin.eazyproperty.co.id/images/project/Icon7.png" />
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
       <div class="row small-gutters categories_grid">
         <div class="col-sm-12 col-md-12">
           <div class="row small-gutters mt-md-0 mt-sm-2">
             <?php
              $name = array("Anagata", "Royal Tulip Springhill ", "Anagata");
              $desc = array("Tanjung Benoa Bali", "Jimbaran Bali", "Canggu Bali");

              for ($i = 0; $i < count($project); $i++) {
                $img = $i == 1 ? '<img style="height:100px;width:100px;position:absolute;top:-70%;left:37%;" src="' . $project[1]->icon_web[0] . '"/>' : '<img style="height:80px;width:80px;position:absolute;top:-65%;left:37%;"src="' . $project[$i]->icon_web[0] . '"/>';
                $sementara = $i == 1 || $i == 2 ? "javascript:void(0)" : base_url('cek/index/' . $project[0]->id);
                if ($project[$i]->id == 4) {
                  $banner_proj = 'Royal Tulip';
                } elseif ($project[$i]->id == 5) {
                  $banner_proj = 'Lavaya';
                } else {
                  $banner_proj = 'Tamora';
                }
                echo '
              <div class="col-sm-4">
                <a href="' . base_url('cek/index/' . $project[$i]->id) . '">
                  <img src="' . $api_img . $banner_proj . '_560x480.jpg" alt="" class="img-fluid">
                  <div class="wrapper">
                  ' . $img . '
                    <h2>' . $name[$i] . '</h2>
                    <h2 style="margin-bottom:10px;">' . $desc[$i] . '</h2>
                  </div>
                </a>
              </div>
            ';
              }
              ?>

           </div>
         </div>
       </div>
     </div>

     <div id="bali" class="white_bg">
       <div class="container margin_60">
         <div class="main_title">
           <h2>Bali <span>The World's</span> Paradise</h2>
           <p>Explore our specially designed offers to enrich your stay and make lasting memories.</p>
         </div>

         <button class="banner_2" type="button" name="button">
           <div class="wrapper d-flex align-items-center opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.3)" style="background-image: url('<?php echo base_url(); ?>/asset/img/coverArticle.jpg');background-position:center;background-size:cover;">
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
          $projectVideos = array(array("/asset/videos/ASuite.mp4", "Anagata Suite"), array("/asset/videos/FSuite.mp4", "Family Suite"), array("/asset/videos/Lobby.mp4", "Lobby"), array("/asset/videos/Premium.mp4", "Premium Room"), array("/asset/videos/Swimpool.mp4", "Swimming Pool"), array("/asset/videos/Units.mp4", "Anagata's Rooms"));
          for ($i = 0; $i < count($projectVideos); $i++) {
            echo '
        <div class="item">
          <div class="hotel_container">
            <div class="ribbon_3 popular"><span>Featured</span></div>
            <video width="320" height="240" controls controlsList="nodownload">
              <source src="' . base_url() . $projectVideos[$i][0] . '" type="video/mp4">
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
         <a href="#" class="btn_1">View all Hotels</a>
       </p>
     </div>



     <div class="container margin_60">
       <div class="main_title">
         <h2>Latest <span>NEWSLETTER</span> </h2>
       </div>

       <div class="row">
         <div class="col-lg-6">
           <a class="box_news" href="<?= base_url() ?>/asset/img/newsletter/pdf/juli.pdf">
             <figure><img src="<?= base_url() ?>/asset/img/newsletter/img/juli.jpeg" alt="">
             </figure>
             <h4 class="font-weight-bold">Menguak Keindahan yang Terlupakan</h4>
             <p>Pantai Tegal Wangi, sebuah surga tersembunyi di Bali yang sering kali luput dari pandangan wisatawan, namun begitu dikagumi oleh penduduk setempat.</p>
           </a>
         </div>
         <div class="col-lg-6">
           <a class="box_news" href="<?= base_url() ?>/asset/img/newsletter/pdf/august.pdf">
             <figure><img src="<?= base_url() ?>/asset/img/newsletter/img/august.jpeg" alt="">
             </figure>
             </ul>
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