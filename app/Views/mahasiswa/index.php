<?= $this->extend("layout") ?>

<?= $this->section("content") ?>

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-3">

    <h4 class="fw-bold mb-0">Data Mahasiswa</h4>

    <a class="btn btn-primary" href="<?= base_url('/mahasiswa/tambah') ?>">
        + Tambah Mahasiswa
    </a>

</div>

<!-- ALERT -->
<?php if (session()->getFlashdata('success')): ?>

<div class="alert alert-success">
    <?= session()->getFlashdata('success'); ?>
</div>

<?php endif; ?>

<!-- CARD -->
<div class="card">

    <div class="card-header">
        Daftar Mahasiswa
    </div>

    <div class="card-body p-0">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Jenis Kelamin</th>
                    <th>Prodi</th>
                    <th>Kelas</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($mahasiswa as $key => $value) : ?>

                <tr>
                    <td><?= $key + 1 ?></td>
                    <td class="fw-semibold"><?= $value['nama'] ?></td>
                    <td><?= $value['nim'] ?></td>
                    <td><?= $value['jenis_kelamin'] ?></td>
                    <td><?= $value['prodi'] ?></td>
                    <td><?= $value['kelas'] ?></td>

                    <td>
                        <a href="<?= base_url('/mahasiswa/edit/'.$value['id']) ?>" 
                           class="btn btn-outline-primary btn-sm me-1">
                           Edit
                        </a>

                        <a href="<?= base_url('/mahasiswa/hapus/'.$value['id']) ?>" 
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Yakin hapus data ini?')">
                           Hapus
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>