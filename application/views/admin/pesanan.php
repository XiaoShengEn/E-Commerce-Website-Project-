<div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Manajemen Pesanan</h3>
                  <h6 class="font-weight-normal mb-0">E.F.S.F. Admin</h6>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-6">  
                      <h4 class="card-title">Data Pesanan</h4>
                    </div>
                    <div class="col-lg-12">
                      <?= $this->session->flashdata('message'); ?>
                    </div>
                  </div>

                  <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th class="text-center">No</th>
                          <th class="text-center">Gambar</th>
                          <th class="text-center">Nama Jasa</th>
                          <th class="text-center">Nama Pemesan</th>
                          <th class="text-center">Email Pemesan</th>
                          <th class="text-center">No. Telepon</th>
                          <th class="text-center">Nama Modelkit</th>
                          <th class="text-center">Bukti Transfer</th>
                          <th class="text-center">Status</th>
                          <th class="text-center">Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $no = 1;
                        foreach ($getAllPesanan as $row) :
                        ?>
                          <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center">
                              <a href="<?= base_url('assets/files/katalog/') . $row->image; ?>" target="_blank">
                                <img src="<?= base_url('assets/files/katalog/') . $row->image; ?>" class="img-fluid"
                                    style="border-radius: 10%; width:60px; height:60px;" alt="">
                              </a>
                            </td>
                            <td class="text-center"><?= $row->jasa_name; ?></td>
                            <td class="text-center"><?= $row->name; ?></td>
                            <td class="text-center"><?= $row->email; ?></td>
                            <td class="text-center"><?= $row->phone_number; ?></td>
                            <td class="text-center"><?= $row->nama_modelkit; ?></td>
                            <td class="text-center">
                              <?php if (!empty($row->bukti_transfer)) : ?>
                                <a href="<?= base_url('assets/files/buktitransfer/') . $row->bukti_transfer; ?>" target="_blank">
                                  <img src="<?= base_url('assets/files/buktitransfer/') . $row->bukti_transfer; ?>"
                                      class="img-fluid" style="width:60px; height:60px; border-radius: 10%;" alt="Bukti">
                                </a>
                              <?php else : ?>
                                <span class="text-muted">Belum Upload</span>
                              <?php endif; ?>
                            </td>
                            <td class="text-center">
                              <?php if ($row->status == 'pending') : ?>
                                <div class="badge badge-primary">Menunggu Konfirmasi</div>
                              <?php elseif ($row->status == 'accepted') : ?>
                                <div class="badge badge-success">Pesanan Diterima</div>
                              <?php else : ?>
                                <div class="badge badge-secondary"><?= ucfirst($row->status); ?></div>
                              <?php endif; ?>
                            </td>
                            <td class="text-center">
                              <?php if ($row->status == 'pending') : ?>
                                <a class="btn btn-sm btn-info"
                                  href="<?= base_url('admin/Pesanan/updateStatus?status=accepted&id=') . $row->order_id; ?>"
                                  title="Terima">Terima</a>
                              <?php else : ?>
                                <a class="btn btn-sm btn-warning"
                                  href="<?= base_url('admin/Pesanan/updateStatus?status=rejected&id=') . $row->order_id; ?>"
                                  title="Batalkan">Batalkan</a>
                              <?php endif; ?>
                              <a class="btn btn-sm btn-danger"
                                href="<?= base_url('admin/Pesanan/delete?id=') . $row->order_id; ?>" title="Hapus"
                                onclick="return confirm('Apakah anda yakin akan menghapus Pesanan ini?')">Delete</a>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            </div>
            </div>