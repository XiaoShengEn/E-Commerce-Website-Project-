<!-- Header -->
<header class="bg-dark py-5" style="
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                url('<?= base_url('assets/landing/img/RXRX.jpg') ?>'); 
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center top;
    width: 100vw;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    position: relative;
    overflow: hidden;
">
    <!-- Decorative elements -->
    <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(255,215,0,0.1), transparent); border-radius: 50%; z-index: 1;"></div>
    <div style="position: absolute; bottom: -80px; left: -80px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(0,48,160,0.15), transparent); border-radius: 50%; z-index: 1;"></div>

    <div class="container px-5" style="position: relative; z-index: 2;">
        <div class="row gx-5 align-items-center justify-content-start" style="min-height: 80vh;">
            <div class="col-lg-8 col-xl-7 col-xxl-6">
                <div class="my-5 text-start">
                    <h1 class="display-4 fw-bolder mb-4" style="color: #ffffff; line-height: 1.2;">
                        Layanan Perakitan Gunpla untuk kamu yang ingin hasil 
                        <span style="color: #ffd700;">maksimal</span> 
                        tanpa repot.
                    </h1>

                    <p class="lead fw-normal mb-4" style="color: #f8f9fa; font-size: 1.3rem; line-height: 1.6;">
                        Spesialis jasa rakit Gunpla untuk hasil yang rapi, presisi, dan siap dipajang. 
                        Cocok untuk kolektor maupun pemula yang ingin tampilan maksimal tanpa ribet.
                    </p>

                    <div class="d-flex justify-content-start gap-3 flex-wrap">
                        <a class="btn btn-lg px-5 py-3 btn-custom" href="#features" style="
                            background: linear-gradient(135deg, #ffd700, #ffed4e);
                            border: none;
                            color: #000;
                            font-weight: bold;
                            border-radius: 50px;
                            text-decoration: none;
                        ">
                            🚀 Mulai Rakit Sekarang!
                        </a>

                        <a class="btn btn-outline-light btn-lg px-5 py-3 btn-custom" href="<?= base_url('tentang') ?>"" style="
                            border: 2px solid rgba(255,255,255,0.8);
                            color: #ffffff;
                            font-weight: 600;
                            border-radius: 50px;
                            background: transparent;
                            text-decoration: none;
                        ">
                            📖 Learn More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Features section-->
<section class="py-5" id="features" style="
    background: linear-gradient(
        to bottom,
        rgba(255,255,255,0.9) 0%,
        rgba(255,255,255,0.7) 20%,
        rgba(255,255,255,0.7) 80%,
        rgba(255,255,255,0.9) 100%
    ),
    url('<?= base_url('assets/landing/img/GUNPLA.jpg') ?>');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    position: relative;
    overflow: hidden;
">
    <!-- Enhanced decorative elements -->
    <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #ffd700, #0030a0, #c60000, #ffd700); z-index: 1;"></div>
    <div style="position: absolute; top: 20px; left: 10%; width: 15px; height: 15px; background: rgba(255,215,0,0.6); border-radius: 50%; z-index: 1;"></div>
    <div style="position: absolute; top: 80px; right: 15%; width: 12px; height: 12px; background: rgba(0,48,160,0.5); border-radius: 50%; z-index: 1;"></div>
    <div style="position: absolute; bottom: 60px; left: 20%; width: 10px; height: 10px; background: rgba(198,0,0,0.6); border-radius: 50%; z-index: 1;"></div>
    
    <div class="container px-5 my-5" style="position: relative; z-index: 2;">
        <div class="row gx-5">
            <!-- Left Column - Enhanced -->
            <div class="col-lg-4 mb-5 mb-lg-0">
                <!-- Title with enhanced styling -->
                <div style="position: relative; margin-bottom: 2rem;">
                    <h2 class="fw-bolder mb-3" style="
                        color: #0030a0; 
                        border-left: 6px solid #ffd700; 
                        padding-left: 20px;
                        position: relative;
                        font-size: 2.2rem;
                    ">
                        Layanan Rakit Gunpla Terbaik
                        <span style="position: absolute; top: -15px; right: -30px; font-size: 3rem; opacity: 0.1;">⚡</span>
                    </h2>
                    <div style="width: 100px; height: 4px; background: linear-gradient(90deg, #ffd700, #ffd700); border-radius: 2px; margin-left: 26px;"></div>
                </div>
                
                <p style="
                    color: #495057; 
                    font-size: 1.1rem; 
                    line-height: 1.7; 
                    margin-bottom: 2rem;
                    background: rgba(255,255,255,0.8);
                    padding: 1rem;
                    border-radius: 10px;
                    border-left: 4px solid #ffd700;
                ">
                    Kami menyediakan layanan perakitan Gunpla profesional dengan kualitas terbaik dan hasil yang memuaskan.
                </p>
        
                <!-- Enhanced Statistics Cards -->
                <div class="row g-3 mb-4">
                    <!-- Card 1: 500+ -->
                    <div class="col-6">
                        <div class="text-center p-4 rounded-3 card" style="
                            background: linear-gradient(135deg, #fce8e8, #fff5f5);
                            border: 2px solid rgba(198,0,0,0.1);
                            box-shadow: 0 8px 25px rgba(198,0,0,0.1);
                        ">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🏆</div>
                            <h3 class="fw-bold mb-1" style="color: #C60000; font-size: 2.5rem;">500+</h3>
                            <small style="color: #6c757d; font-weight: 600;">Project Selesai</small>
                        </div>
                    </div>

                    <!-- Card 2: 98% -->
                    <div class="col-6">
                        <div class="text-center p-4 rounded-3 card" style="
                            background: linear-gradient(135deg, #fff9db, #fffef7);
                            border: 2px solid rgba(255,215,0,0.2);
                            box-shadow: 0 8px 25px rgba(255,215,0,0.15);
                        ">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">⭐</div>
                            <h3 class="fw-bold mb-1" style="color: #FFD700; font-size: 2.5rem;">98%</h3>
                            <small style="color: #6c757d; font-weight: 600;">Kepuasan</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Enhanced Service Cards -->
<div class="col-lg-8">
    <div class="row gx-4 row-cols-1 row-cols-md-2">
        <!-- Card 1: Perakitan Presisi -->
        <div class="col mb-4 h-100">
            <div class="card h-100 border-0 rounded-4" style="box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                <div class="position-relative overflow-hidden">
                    <img src="<?= base_url('assets/landing/img/Perakitan.jpg') ?>" alt="Perakitan Presisi" style="width: 100%; height: 220px; object-fit: cover; object-position: center; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <span class="badge position-absolute top-0 end-0 m-3" style="background: linear-gradient(135deg, #0030a0, #004dcf); font-size: 1rem; padding: 0.7rem 1rem; border-radius: 50px;">1</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title mb-3" style="color: #0030a0; font-weight: bold; font-size: 1.3rem;">🔧 Perakitan Presisi</h5>
                    <p class="card-text mb-3" style="color: #6c757d; line-height: 1.6;">Dirakit oleh ahli berpengalaman dengan hasil rapi dan kuat, siap dipajang atau difoto.</p>
                </div>
            </div>
        </div>

        <!-- Card 2: Detail & Pewarnaan -->
        <div class="col mb-4 h-100">
            <div class="card h-100 border-0 rounded-4" style="box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                <div class="position-relative overflow-hidden">
                    <img src="<?= base_url('assets/landing/img/Panelling.jpg') ?>" alt="Detail & Pewarnaan" style="width: 100%; height: 220px; object-fit: cover; object-position: center; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <span class="badge position-absolute top-0 end-0 m-3" style="background: linear-gradient(135deg, #28a745, #34ce57); font-size: 1rem; padding: 0.7rem 1rem; border-radius: 50px;">2</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title mb-3" style="color: #28a745; font-weight: bold; font-size: 1.3rem;">🎨 Detail & Pewarnaan</h5>
                    <p class="card-text mb-3" style="color: #6c757d; line-height: 1.6;">Panel lining, decaling, dan painting untuk hasil yang lebih hidup dan realistis.</p>
                </div>
            </div>
        </div>

        <!-- Card 3: Pengemasan Aman -->
        <div class="col mb-4 h-100">
            <div class="card h-100 border-0 rounded-4" style="box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                <div class="position-relative overflow-hidden">
                    <img src="<?= base_url('assets/landing/img/Pengemasan.jpg') ?>" alt="Pengemasan Aman" style="width: 100%; height: 220px; object-fit: cover; object-position: center; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <span class="badge position-absolute top-0 end-0 m-3" style="background: linear-gradient(135deg, #ffc107, #ffed4e); color: #000; font-size: 1rem; padding: 0.7rem 1rem; border-radius: 50px;">3</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title mb-3" style="color: #ffc107; font-weight: bold; font-size: 1.3rem;">📦 Pengemasan Aman</h5>
                    <p class="card-text mb-3" style="color: #6c757d; line-height: 1.6;">Dikirim dengan aman dalam kemasan agar hasil tetap utuh sampai rumahmu.</p>
                </div>
            </div>
        </div>

        <!-- Card 4: Cepat & Tepat Waktu -->
        <div class="col h-100">
            <div class="card h-100 border-0 rounded-4" style="box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                <div class="position-relative overflow-hidden">
                    <img src="<?= base_url('assets/landing/img/Paket Cepat.jpg') ?>" alt="Cepat & Tepat Waktu" style="width: 100%; height: 220px; object-fit: cover; object-position: center; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <span class="badge position-absolute top-0 end-0 m-3" style="background: linear-gradient(135deg, #17a2b8, #20c0db); font-size: 1rem; padding: 0.7rem 1rem; border-radius: 50px;">4</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title mb-3" style="color: #17a2b8; font-weight: bold; font-size: 1.3rem;">⚡ Cepat & Tepat Waktu</h5>
                    <p class="card-text mb-3" style="color: #6c757d; line-height: 1.6;">Proses pengerjaan cepat tanpa mengorbankan kualitas. Estimasi waktu jelas sejak awal.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

