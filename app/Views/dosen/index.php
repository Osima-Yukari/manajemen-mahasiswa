<?= $this->extend("layout") ?>
<?= $this->section("content") ?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Data Dosen</h4>

    <a class="btn btn-primary" href="<?= base_url('/dosen/tambah') ?>">
        + Tambah Dosen
    </a>
</div>

<!-- ALERT -->
<?php if (session()->getFlashdata('success')): ?>

<div class="alert alert-success">
    <?= session()->getFlashdata('success'); ?>
</div>

<?php endif; ?>

<div class="card">

    <div class="card-header">
        Daftar Dosen
    </div>

    <div class="card-body p-0">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>NIDN</th>
                    <th>NRP</th>
                    <th>Prodi</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach($dosen as $key => $value) : ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td class="fw-semibold"><?= $value['nama'] ?></td>
                    <td><?= $value['nidn'] ?></td>
                    <td><?= $value['nrp'] ?></td>
                    <td><?= $value['prodi'] ?></td>
                    <td><?= $value['no_hp'] ?></td>
                    <td><?= $value['email'] ?></td>

                    <td>
                        <a href="<?= base_url('/dosen/edit/'.$value['id']) ?>" 
                           class="btn btn-outline-primary btn-sm me-1">
                           Edit
                        </a>

                        <a href="<?= base_url('/dosen/hapus/'.$value['id']) ?>" 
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