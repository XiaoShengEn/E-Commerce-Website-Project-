<!-- Services section -->
<section id="services" style="
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    width: 100%;
    padding-top: 0.5rem;
    padding-bottom: 5rem;
">
    <div class="container px-5 my-5">
        <!-- Enhanced Header -->
        <div class="row gx-5 justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="text-center">
                    <h2 class="fw-bolder mb-4" style="
                        color: #0030a0; 
                        font-size: 2.5rem;
                    ">
                        Jasa Rakit Tersedia
                        <span style="position: absolute; top: -20px; right: -30px; font-size: 3rem; opacity: 0.1;">🤖</span>
                    </h2>
                    <div style="width: 120px; height: 4px; background: linear-gradient(90deg, #ffd700, #0030a0, #c60000); margin: 0 auto 2rem; border-radius: 2px;"></div>
                    <p class="lead fw-normal text-muted mb-5" style="
                        font-size: 1.2rem; 
                        line-height: 1.7;
                        background: rgba(255,255,255,0.8);
                        padding: 1.5rem;
                        border-radius: 15px;
                        border-left: 5px solid #ffd700;
                    ">
                        Kami menyediakan layanan perakitan Gunpla profesional dan rapi. Bangun koleksi impianmu tanpa repot, dengan hasil maksimal dan presisi tinggi.
                    </p>
                </div>
            </div>
        </div>
        

      <!-- Container untuk grid -->
<div class="row gx-4 gy-4 justify-content-center">
<?php foreach ($getAllKatalog as $row) : ?>
  <div class="col-lg-4 col-md-6 mb-4">
    <div class="card h-100 border-0 rounded-4"
         style="cursor: pointer; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: rgba(255,255,255,0.95); overflow: hidden; transition: all 0.3s ease;"
         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 25px 45px rgba(0,0,0,0.2)'"
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)'"
         data-bs-toggle="modal" 
         data-bs-target="#formModal"
         data-id="<?= $row->catalogue_id ?>"
         data-name="<?= $row->jasa_name ?>"
         data-price="<?= $row->price ?>">

      <div class="position-relative overflow-hidden">
        <div style="height: 220px; overflow: hidden; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
          <img src="<?= base_url('assets/files/katalog/') . $row->image ?>" 
               alt="<?= $row->jasa_name ?>" 
               style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>

      <div class="card-body p-4 d-flex flex-column">
        <h5 class="card-title mb-3" style="color: #000000; font-weight: bold; font-size: 1.3rem;">
          <?= $row->jasa_name; ?>
        </h5>
        <p class="card-text mb-3 flex-grow-1" style="color: #6c757d; text-decoration: none;">
          <?= strip_tags($row->description); ?>
        </p>
        <div class="mt-auto">
          <div style="background: linear-gradient(135deg, #fffbe6, #fff5cc); padding: 0.8rem; border-radius: 10px; border-left: 4px solid #ffc107;">
            <p class="mb-0" style="color: #ffc107; font-weight: bold;">
              Harga: Rp <?= number_format($row->price, 2, ",", "."); ?>
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
<?php endforeach; ?>
</div>


<!-- Modal Pemesanan -->
<form id="orderForm" enctype="multipart/form-data">
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title" id="formModalLabel">Form Pemesanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body">

        <!-- Hidden inputs (harus di dalam form/modal-body) -->
        <input type="hidden" name="id" value="">
        <input type="hidden" name="price" value="">

        <!-- Paket dipilih -->
        <div class="form-group mb-3">
          <label for="namaPaket">Paket yang Dipilih:</label>
          <input type="text" class="form-control" id="namaPaket" value="" disabled>
        </div>

        <!-- Harga paket -->
        <div class="form-group mb-3">
          <label for="hargaPaket">Harga Paket:</label>
          <input type="text" class="form-control" id="hargaPaket" value="" disabled>
        </div>

        <!-- Nama -->
        <div class="mb-3">
          <label for="name" class="form-label">Nama</label>
          <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <!-- No Telepon -->
        <div class="mb-3">
          <label for="phone" class="form-label">No. Telepon</label>
          <input type="text" class="form-control" id="phone" name="phone_number" required>
        </div>

        <!-- Nama Model Kit -->
        <div class="mb-3">
          <label for="namaModelKit" class="form-label">Nama Model Kit</label>
          <input type="text" class="form-control" id="namaModelKit" name="nama_modelkit" required>
        </div>

        <!-- Metode Pengiriman -->
        <div class="mb-3">
          <label for="pengiriman" class="form-label">Pilih Metode Pengiriman</label>
          <select class="form-select" id="pengiriman" name="metode_pengiriman" required>
              <option value="" disabled selected>Pilih metode pengiriman</option>
              <option value="Kurir">Via Kurir</option>
              <option value="Pick Up Sendiri">Pick Up Sendiri</option>
          </select>
        </div>

        <!-- Pembayaran Info -->
        <div class="mb-3">
          <div class="alert alert-primary mb-0" role="alert">
            <strong>Metode Pembayaran:</strong><br>
            BCA: <strong>a/n Shaun Patrick Hendra - 01928340194</strong><br>
            GoPay / OVO: <strong>0821 2364 1726</strong>
          </div>
        </div>

        <!-- Bukti Transfer -->
        <div class="mb-3">
          <label for="bukti_transfer" class="form-label">Bukti Transfer</label>
          <input class="form-control" type="file" id="bukti_transfer" name="bukti_transfer" accept="image/*" required>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary w-100">Kirim</button>

      </div>
    </div>
  </div>
</div>
</form>

<!-- Toast container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="submittedToast"
       class="toast align-items-center text-bg-success border-0"
       role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        ✅ Order Submitted!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto"
              data-bs-dismiss="toast" aria-label="Tutup"></button>
    </div>
  </div>
</div>

<!-- Js -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('orderForm');
  const modalEl = document.getElementById('formModal');
  const toastEl = document.getElementById('submittedToast');
  const toast = new bootstrap.Toast(toastEl);

  document.querySelectorAll('[data-bs-target="#formModal"]').forEach(card => {
    card.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      const name = this.getAttribute('data-name');
      const price = this.getAttribute('data-price');

      document.querySelector('input[name="id"]').value = id;
      document.querySelector('input[name="price"]').value = price;
      document.getElementById('namaPaket').value = name;
      document.getElementById('hargaPaket').value = "Rp" + parseInt(price).toLocaleString('id-ID');
    });
  });

  form.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch('<?= base_url("Jasa/pesan"); ?>', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(response => {
      if (response.status === 'success') {
        // Reset form, tutup modal, tampilkan toast
        form.reset();
        bootstrap.Modal.getInstance(modalEl).hide();
        toast.show();

        // Setelah 1,5 detik, refresh halaman
        setTimeout(() => {
          location.reload();
        }, 1500);
      } else {
        alert('❌ Gagal: ' + (response.message || 'Terjadi kesalahan'));
      }
    })
    .catch(error => {
      alert('❌ Error: ' + error);
    });
  });
});
</script>


</div>
</section>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
