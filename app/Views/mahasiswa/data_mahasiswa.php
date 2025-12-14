<?= $this->extend('template/template') ?>
<?= $this->section('isi') ?>
<div class="container">
    <div class="card mt-3">
        <div class="card-header">
            <b><?= $title ?></b>
        </div>
        <div class="card-body">
            <a href="<?= base_url('mahasiswa/tambah') ?>" class="btn btn-info mb-3">Tambah</a>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; foreach ($mahasiswa as $key): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $key['nim'] ?></td>
                        <td><?= $key['nama'] ?></td>
                        <td><?= $key['alamat'] ?></td>
                        <td><?= $key['no_hp'] ?></td>
                        <td>
                            <a href="<?= base_url('mahasiswa/edit/'.$key['id']) ?>" class="btn btn-sm btn-info">
                            Edit</a>
                           <button class="btn btn-sm btn-danger" onclick="hapusData(<?= $key['id'] ?>)">
                            Hapus</button>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
function hapusData(id) {
    Swal.fire({
        title: 'Yakin?',
        text: 'Data mahasiswa akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "<?= base_url('mahasiswa/hapus') ?>/" + id;
        }
    });
}
</script>

<?= $this->endSection() ?>
