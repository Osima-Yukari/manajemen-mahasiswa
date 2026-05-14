<?= $this->extend("layout") ?>

<?= $this->section("content") ?>

<!-- HEADER -->
<div class="mb-3">
    <h4 class="fw-bold">Edit Mahasiswa</h4>
    <small class="text-muted">Perbarui data mahasiswa</small>
</div>

<div class="card">

    <div class="card-header">
        Form Edit Mahasiswa
    </div>

    <div class="card-body">

    <form action="<?= base_url('/mahasiswa/update/'.$mhs['id']) ?>" method="POST">
        <?= csrf_field(); ?>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $mhs['nama']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" value="<?= $mhs['nim']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <input type="text" name="jenis_kelamin" class="form-control" value="<?= $mhs['jenis_kelamin']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Prodi</label>
                <input type="text" name="prodi" class="form-control" value="<?= $mhs['prodi']; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control" value="<?= $mhs['kelas']; ?>">
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Update Data
            </button>

            <a href="<?= base_url('/mahasiswa') ?>" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>

    </form>

    </div>

</div>

<?= $this->endSection() ?>