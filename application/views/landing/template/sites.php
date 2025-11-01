<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title><?= $title ?></title>
        <!-- Favicon-->
        <link rel="icon" href="<?= base_url('assets/landing/img/Builds.png') ?>" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link rel="stylesheet" href="<?= base_url('assets/landing/css/styles.css') ?>">
    </head>
    <body class="d-flex flex-column h-100">
        <main class="flex-shrink-0">
<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-white sticky-top">
    <div class="container px-5">
        <a class="navbar-brand" href="<?= base_url(); ?>">
            <img src="<?= base_url('assets/landing/img/Builds.png') ?>" alt="Logo" height="55">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('tentang') ?>">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('jasa') ?>">Jasa Rakit</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('cek') ?>">Cek Pesanan</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('faq') ?>">FAQ</a></li>
            </ul>
        </div>
    </div>
</nav>

    <?php $this->load->view($pages); ?>  

<footer style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 60px 0 20px 0; margin-top: auto;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 60px; margin-bottom: 40px;">
            
            <div>
                <div style="display: flex; align-items: center; margin-bottom: 20px;">
                    <div style="padding: 10px; border-radius: 8px; margin-left: 20px; display: flex; align-items: center; justify-content: center; width: 60px; height: 60px;">
                        <img src="<?= base_url('assets/landing/img/Builds.png') ?>" alt="Logo" style="width: 90px; height: 90px; object-fit: contain;">
                    </div>
                </div>
                <p style="line-height: 1.6; margin: 0; font-size: 14px; color: #e8f0fe; margin-left: 1px;">
                    Terinspirasi dari Earth Federation Space Force, kami hadir untuk merakit Gunpla-mu dengan presisi tingkat militer, ikuti kami untuk info terbaru seputar layanan, tips Gunpla, dan update proyek terbaru kami.
                </p>
            </div>
            
            <!-- Menu Company -->
            <div>
                <h4 style="font-size: 18px; font-weight: 600; margin-bottom: 20px; color: white;">Eksplorasi</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 12px;">
                        <a href="<?= base_url('tentang') ?>" style="color: #e8f0fe; text-decoration: none; font-size: 14px; transition: color 0.3s ease;" 
                           onmouseover="this.style.color='white'" onmouseout="this.style.color='#e8f0fe'">
                            Tentang Kami
                        </a>
                    </li>
                    <li style="margin-bottom: 12px;">
                        <a href="<?= base_url('jasa') ?>" style="color: #e8f0fe; text-decoration: none; font-size: 14px; transition: color 0.3s ease;"
                           onmouseover="this.style.color='white'" onmouseout="this.style.color='#e8f0fe'">
                            Jasa Rakit
                        </a>
                    </li>
                    <li style="margin-bottom: 12px;">
                        <a href="<?= base_url('cek') ?>" style="color: #e8f0fe; text-decoration: none; font-size: 14px; transition: color 0.3s ease;"
                           onmouseover="this.style.color='white'" onmouseout="this.style.color='#e8f0fe'">
                            Cek Pesanan
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Menu Know More -->
            <div>
                <h4 style="font-size: 18px; font-weight: 600; margin-bottom: 20px; color: white;">Know More</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 12px;">
                        <a href="<?= base_url('faq') ?>" style="color: #e8f0fe; text-decoration: none; font-size: 14px; transition: color 0.3s ease;"
                           onmouseover="this.style.color='white'" onmouseout="this.style.color='#e8f0fe'">
                            Support
                        </a>
                    </li>
                    <li style="margin-bottom: 12px;">
                        <a href="#" style="color: #e8f0fe; text-decoration: none; font-size: 14px; transition: color 0.3s ease;"
                           onmouseover="this.style.color='white'" onmouseout="this.style.color='#e8f0fe'">
                            Privacy Policy
                        </a>
                    </li>
                    <li style="margin-bottom: 12px;">
                        <a href="#" style="color: #e8f0fe; text-decoration: none; font-size: 14px; transition: color 0.3s ease;"
                           onmouseover="this.style.color='white'" onmouseout="this.style.color='#e8f0fe'">
                            Terms & Conditions
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; text-align: center;">
            <p style="margin: 0; color: #e8f0fe; font-size: 14px;">
                &copy; <?= date('Y') ?> E.F.S.F Builder - All Rights Reserved
            </p>
        </div>
    </div>
</footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>