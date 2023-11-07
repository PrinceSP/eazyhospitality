	<main id="mainContent">
    <section id="hero" class="login">
			<img style="background-size: cover;height:100%;width:100%;filter: blur(4px);-webkit-filter: blur(4px);position:fixed;top:0;left:0;" src="https://dev-eazy.ipnet.co.id/images/project/Cover0.jpg" alt="backgroundImage">
    	<div class="container">
      	<div class="row justify-content-center">
        	<div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
          	<div id="login">
    					<div class="text-center">
								<img style="height:125px;width:125px;" src="<?= base_url() ?>/asset/img/eazyDark.png"/>
								<img style="height:115px;width:115px;" src="<?= base_url() ?>/asset/img/hotbizDark.png"/>
							</div>
              <hr>
              <br/>
              <br/>
              <form method="post" action="<?=base_url('login/logpros')?>">
                <div class="form-group">
                  <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Email / Mobile Number</label>
                  <input style="font-family:Quicksand;" type="text" class="form-control " name="email" placeholder="Enter your Email or Mobile Number">
                </div>
                <div class="form-group">
                  <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Password</label>
                  <input style="font-family:Quicksand;" type="password" class="form-control " name="password" placeholder="Enter your Password">
                </div>
								<p class="small">
									<a style="font-family:Quicksand;font-size:0.875rem;" href="#">Forgot Password?</a>
								</p>
								<label>
									<input type="checkbox" name="terms" id="termsCheckbox" required>
									I agree to the <a href="terms_and_conditions.html" target="_blank" style="color:#00f;">Terms and Conditions</a>
								</label>
								<br/>
								<br/>

                <input style="font-family:Quicksand;font-size:1.187rem;font-weight:900;margin-top:10px;" type="submit" class="btn_full" value="Sign IN">
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
		<div id="tncModal" class="modal">
			<div class="modal-content">
	      <div class="modal-header" style="position:sticky;">
	        <h3 class="modal-title">Member's Terms and Condition</h3>
					<span id="tncClose" class="cross-stand-alone"></span>
	      </div>
	      <div class="modal-body-custom" style="min-height:400px;height:500px;max-height:600px;display:flex;flex-direction:column;margin:20px;">
					<h4>Syarat dan Ketentuan Booking Kamar menggunakan Tiket Menginap Gratis</h4>
			    <ul>
		        <li>Pemesanan kamar menggunakan tiket menginap gratis harus dilakukan paling lambat 7 hari sebelum tanggal yang dipilih untuk low season dan 21 hari untuk peak season</li>
		        <li>Apabila tiket menginap gratis masih tersedia sesuai data anggota, maka pesanan akan terkonfirmasi</li>
		        <li>Apabila jumlah tiket menginap gratis yang akan digunakan kurang dari jumlah malam menginap yang dipilih, maka anggota dapat melanjutkan pemesanan dengan menggunakan Hak Diskon dan melakukan pembayaran secara non-tunai</li>
		        <li>Jumlah keanggotaan yang dimiliki sama dengan jumlah maksimum kamar yang akan dipakai secara bersamaan jika menggunakan tiket menginap gratis</li>
		        <li>Tiket menginap gratis dan Hak Diskon dapat digunakan secara bersamaan</li>
		        <li>Tiket menginap gratis akan secara otomatis diperbaharui setiap tahunnya sesuai kepemilikan tiket menginap anggota</li>
		        <li>Tiket menginap gratis tahun berjalan tidak bisa di akumulasi di tahun berikutnya</li>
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
					<label class="mx-auto mt-2">
						<input type="checkbox" id="acceptTnC">
						I have read and accepted the Terms and Conditions
					</label>
					<button id="agreeBtn" type="button" name="button" class="btn btn-success mb-2 mx-auto" disabled>I Agree</button>
	      </div>
	    </div>
	  </div>
	</main><!-- End main -->
