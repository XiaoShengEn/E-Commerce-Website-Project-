<!-- Cek Status Pesanan -->
<section class="page-section py-5" id="status">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold">🔍 Cek Status Pesanan</h2>
      <p class="text-muted">Masukkan nama modelkit dan email kamu untuk mengetahui statusnya.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8 col-sm-10">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <form id="checkStatusForm" onsubmit="return checkOrderStatus(event)">
              <div class="mb-3">
                <label for="checkModelkit" class="form-label">Nama Modelkit *</label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="checkModelkit" 
                  name="nama_modelkit" 
                  placeholder="Contoh: HG RX-78-2 Gundam" 
                  required 
                />
              </div>

              <div class="mb-3">
                <label for="checkEmail" class="form-label">Email *</label>
                <input 
                  type="email" 
                  class="form-control" 
                  id="checkEmail" 
                  name="email" 
                  placeholder="you@example.com" 
                  required 
                />
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary fw-semibold">
                  🔎 Cek Status
                </button>
              </div>
            </form>

            <!-- Hasil Status -->
            <div id="statusMessage" class="mt-4 text-center fw-semibold"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SCRIPT -->
<script>
function checkOrderStatus(event) {
  event.preventDefault();

  const nama_modelkit = document.getElementById('checkModelkit').value.trim();
  const email = document.getElementById('checkEmail').value.trim();
  const statusMessage = document.getElementById('statusMessage');

  statusMessage.innerHTML = "⏳ Memproses...";

  fetch("<?= base_url('Status/cek') ?>", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `nama_modelkit=${encodeURIComponent(nama_modelkit)}&email=${encodeURIComponent(email)}`
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      let text = "";
      switch (data.status) {
        case 'pending':
          text = "🕐 Status Pesanan: <span class='text-warning'>Menunggu Persetujuan</span>";
          break;
        case 'accepted':
          text = "✅ Status Pesanan: <span class='text-success'>Diterima</span>";
          break;
        case 'rejected':
          text = "❌ Status Pesanan: <span class='text-danger'>Ditolak</span>";
          break;
        default:
          text = "⚠️ Status Pesanan: Tidak diketahui";
      }
      statusMessage.innerHTML = text;
    } else {
      statusMessage.innerHTML = "❌ " + data.message;
    }
  })
  .catch(error => {
    statusMessage.innerHTML = "❗ Terjadi kesalahan saat memproses permintaan.";
    console.error(error);
  });
}
</script>