                <!-- Page Content-->
                            <!-- Section dengan background gambar untuk judul FAQ saja -->
                <section class="py-5" id="features" style="
                    background: linear-gradient(
                        to bottom,
                        rgba(255,255,255,0.9) 0%,
                        rgba(255,255,255,0.7) 20%,
                        rgba(255,255,255,0.7) 80%,
                        rgba(255,255,255,0.9) 100%
                    ),
                    url('<?= base_url('assets/landing/img/GUNPLAA.webp') ?>');
                    background-size: cover;
                    background-position: center;
                    background-attachment: fixed;
                    position: relative;
                    overflow: hidden;
                ">
                    <div class="container px-5 my-5">
                        <div class="text-center mb-5">
                            <h1 class="fw-bolder">Frequently Asked Questions</h1>
                            <p class="lead fw-normal text-muted mb-0">How can we help you?</p>
                        </div>
                    </div>
                </section>

                <section class="py-5">
                    <div class="container px-5 my-5">
                        <div class="row gx-5">
                            <div class="col-xl-8">
                            <!-- FAQ Accordion 1-->
                            <h2 class="fw-bolder mb-3">Pemesanan &amp; Pengiriman   </h2>
                            <div class="accordion mb-5" id="accordionExample">
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingOne"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Kapan pesanan saya dikirim?</button></h3>
                                    <div class="accordion-collapse collapse" id="collapseOne" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <strong>Pesananmu akan dikirim sesuai dengan jadwal dari masing-masing jasa pengiriman.</strong>
                                            Pesananmu akan dikirim sesuai dengan jadwal dari masing-masing jasa ekspedisi. Untuk JNE Express, pengiriman dilakukan dua kali sehari: pukul 11.00 untuk layanan kilat (JNE YES) dan pesanan yang masuk sebelum pukul 10.00 pagi, serta pukul 15.30 untuk layanan reguler dan pesanan yang masuk setelah pukul 10.00. Sementara itu, J&T dan SiCepat melakukan penjemputan paket sekali sehari pada pukul 15.00; jika pesanan masuk setelah waktu tersebut, pengiriman akan dilakukan keesokan harinya. Namun, jika keesokan harinya jatuh pada hari libur nasional atau hari libur toko, maka pengiriman akan dilakukan di hari kerja berikutnya.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingTwo"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Apakah bisa order di website tapi barang diambil sendiri?</button></h3>
                                    <div class="accordion-collapse collapse" id="collapseTwo" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <strong>Bisa.</strong>
                                            Pastikan sewaktu di halaman checkout, kamu memilih opsi ‘Ambil sendiri di toko‘.
                                            Pesananmu akan di-keep dan siap kamu ambil saat kamu datang ke toko.

                                            Ingat ya, batas waktu penyelesaian transaksi ‘Ambil sendiri di toko’ adalah 1×24 jam sejak order diterima.
                                            Jika melewati batas waktu tersebut, maka pesanan akan dibatalkan.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingThree"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Di mana saya mendapatkan nomor resi pengiriman?</button></h3>
                                    <div class="accordion-collapse collapse" id="collapseThree" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <strong>Resi pengiriman selalu kami kirimkan melalui email,</strong>
                                            segera setelah pengiriman dilakukan dan nomor resi kami dapatkan dari pihak jasa pengiriman.
                                            Kamu bisa melakukan tracking barang di website resmi setiap jasa pengiriman yang sudah dipilih sebelumnya.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Accordion 2-->
                            <h2 class="fw-bolder mb-3">Pembayaran &amp; Kendala Order</h2>
                            <div class="accordion mb-5 mb-xl-0" id="accordionExample2">
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingOne"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne2" aria-expanded="false" aria-controls="collapseOne2">Apa saja jenis pembayaran yang tersedia</button></h3>
                                    <div class="accordion-collapse collapse" id="collapseOne2" aria-labelledby="headingOne" data-bs-parent="#accordionExample2">
                                        <div class="accordion-body">
                                            <strong>Tersedia tiga metode pembayaran yang dapat kamu pilih: </strong>
                                            melalui QRIS (scan kode QR dengan semua e-wallet), transfer bank, atau bayar langsung di toko GundamNesia bagi kamu yang bisa datang langsung ke lokasi. Perlu diingat, batas waktu pembayaran adalah 1×24 jam sejak pesanan dibuat. Jika melewati batas waktu tersebut, pesanan akan otomatis dibatalkan.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingTwo"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo2" aria-expanded="false" aria-controls="collapseTwo2">Kenapa saya tidak dapat email apapun saat saya order?</button></h3>
                                    <div class="accordion-collapse collapse" id="collapseTwo2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample2">
                                        <div class="accordion-body">
                                            <strong>Biasanya ini terjadi karena</strong>
                                            email address yang dimasukkan saat proses checkout memiliki kesalahan atau bisa juga terjadi typo.
                                            Hubungi kami via Facebook chat atau Instagram DM agar kami bisa segera membantu mengecek pesananmu.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="headingThree"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree2" aria-expanded="false" aria-controls="collapseThree2">Saya sudah bayar tapi kok status order saya masih on-hold?</button></h3>
                                    <div class="accordion-collapse collapse" id="collapseThree2" aria-labelledby="headingThree" data-bs-parent="#accordionExample2">
                                        <div class="accordion-body">
                                            <strong>Pastikan kamu sudah melakukan konfirmasi pembayaran</strong>
                                            melalui link yang dikirimkan melalui email yang kamu gunakan saat checkout.
                                            Jika kamu sudah melakukan konfirmasi tapi status pesananmu belum berubah, hubungi kami via Facebook chat atau Instagram DM.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card border-0 bg-light mt-xl-5">
                                <div class="card-body p-4 py-lg-5">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="text-center">
                                            <div class="h6 fw-bolder">Have more questions?</div>
                                            <p class="text-muted mb-4">
                                                Contact us at
                                                <br />
                                                <a href="#!">efsfbuilds@gmail.com</a>
                                            </p>
                                            <div class="h6 fw-bolder">Follow us</div>
                                            <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-twitter"></i></a>
                                            <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-facebook"></i></a>
                                            <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-linkedin"></i></a>
                                            <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-youtube"></i></a>
                                                      </div>
                                                    </div>
                                                  </div>
                                             </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </section>
        </main>