<?= $this->extend("layout") ?>

<?= $this->section("content") ?>

<!-- HEADER -->
<div class="mb-3">
    <h4 class="fw-bold">Edit Dosen</h4>
    <small class="text-muted">Perbarui data dosen</small>
</div>

<div class="card">

    <div class="card-header">
        Form Edit Dosen
    </div>

    <div class="card-body">

    <form action="<?= base_url('/dosen/update/'.$dsn['id']) ?>" method="POST">
        <?= csrf_field(); ?>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $dsn['nama']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NIDN</label>
                <input type="text" name="nidn" class="form-control" value="<?= $dsn['nidn']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NRP</label>
                <input type="text" name="nrp" class="form-control" value="<?= $dsn['nrp']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Prodi</label>
                <input type="text" name="prodi" class="form-control" value="<?= $dsn['prodi']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= $dsn['no_hp']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= $dsn['email']; ?>">
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Update Data
            </button>

            <a href="<?= base_url('/dosen') ?>" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>

    </form>

    </div>

</div>

<?= $this->endSection() ?>