<?= $this->extend("layout") ?>

<?= $this->section("content") ?>

<!-- HEADER -->
<div class="mb-3">
    <h4 class="fw-bold">Tambah Mahasiswa</h4>
    <small class="text-muted">Silakan isi data mahasiswa dengan lengkap</small>
</div>

<div class="card">

    <div class="card-header">
        Form Input Mahasiswa
    </div>

    <div class="card-body">

    <form action="<?= base_url('/mahasiswa/tambah')?>" method="POST">

        <?= csrf_field(); ?>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NIM</label>
                <input type="text" class="form-control" name="nim" placeholder="Masukkan NIM">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <input type="text" class="form-control" name="jenis_kelamin" placeholder="Laki-laki / Perempuan">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Prodi</label>
                <input type="text" class="form-control" name="prodi" placeholder="Contoh: Teknik Informatika">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" class="form-control" name="kelas" placeholder="Contoh: TIF 2A">
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Simpan Data
            </button>

            <a href="<?= base_url('/mahasiswa') ?>" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>

    </form>

    </div>

</div>

<?= $this->endSection() ?>