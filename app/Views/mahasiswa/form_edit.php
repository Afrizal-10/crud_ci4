<?= $this->extend('template/template') ?>
<?= $this->section('isi') ?>
<div class="container">
    <div class="card mt-3">
        <div class="card-header">
            <b><?= $title ?></b>
        </div>
        <div class="card-body">
            <form class="row g-3" action="<?= base_url('mahasiswa/update') ?>" method="post">
                <input type="hidden" name="id" value="<?= $mahasiswa['id'] ?>">
                <div class="col-6">
                    <label class="form-label">NPM</label>
                    <input type="text" name="nim" class="form-control" value="<?= $mahasiswa['nim'] ?>">
                </div>
                <div class="col-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= $mahasiswa['nama'] ?>">
                </div>
                <div class="col-6">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="<?= $mahasiswa['alamat'] ?>">
                </div>
                <div class="col-6">
                    <label class="form-label">HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= $mahasiswa['no_hp'] ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>
                    <a href="<?= base_url('mahasiswa') ?>" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
