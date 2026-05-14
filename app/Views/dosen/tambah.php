<?= $this->extend("layout") ?>

<?= $this->section("content") ?>

<!-- HEADER -->
<div class="mb-3">
    <h4 class="fw-bold">Tambah Dosen</h4>
    <small class="text-muted">Silakan isi data dosen</small>
</div>

<div class="card mt-3">

    <div class="card-header">
        Form Tambah Dosen
    </div>

    <div class="card-body">

    <form action="<?= base_url('/dosen/tambah')?>" method="POST">

        <?= csrf_field(); ?>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NIDN</label>
                <input type="text" class="form-control" name="nidn">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NRP</label>
                <input type="text" class="form-control" name="nrp">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Prodi</label>
                <input type="text" class="form-control" name="prodi">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" class="form-control" name="no_hp">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="<?= base_url('/dosen') ?>" class="btn btn-outline-secondary">Kembali</a>
        </div>

    </form>

    </div>

</div>

<?= $this->endSection() ?>