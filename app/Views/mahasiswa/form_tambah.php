<?php $validation = session('validation') ?? \Config\Services::validation(); ?>
<?= $this->extend('template/template') ?>
<?= $this->section('isi') ?>

<div class="container mt-5 pt-4">
    <div class="card mt-3">
        <div class="card-header">
            <b><?= $title ?></b>
        </div>
        <div class="card-body">
            <form class="row g-3" action="<?= base_url('mahasiswa/simpan') ?>" method="post">
                <div class="col-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama"
                        class="form-control <?= $validation->hasError('nama') ? 'is-invalid' : '' ?>"
                        value="<?= old('nama') ?>">
                    <div class="invalid-feedback">
                        <?= $validation->getError('nama') ?>
                    </div>
                </div>
                <div class="col-6">
                    <label class="form-label">NPM</label>
                    <input type="text" name="nim"
                        class="form-control <?= $validation->hasError('nim') ? 'is-invalid' : '' ?>"
                        value="<?= old('nim') ?>">
                    <div class="invalid-feedback">
                        <?= $validation->getError('nim') ?>
                    </div>
                </div>
                <div class="col-6">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat"
                        class="form-control <?= $validation->hasError('alamat') ? 'is-invalid' : '' ?>"
                        value="<?= old('alamat') ?>">
                    <div class="invalid-feedback">
                        <?= $validation->getError('alamat') ?>
                    </div>
                </div>
                <div class="col-6">
                    <label class="form-label">HP</label>
                    <input type="text" name="no_hp"
                        class="form-control <?= $validation->hasError('no_hp') ? 'is-invalid' : '' ?>"
                        value="<?= old('no_hp') ?>">
                    <div class="invalid-feedback">
                        <?= $validation->getError('no_hp') ?>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('mahasiswa') ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
