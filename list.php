<h1>List Data Tamu</h1>
<a class="btn btn-primary" href="index.php?page=create">Tambah data</a>

<table class="table">
    <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Nama</th>
            <th scope="col">Email</th>
            <th scope="col">Komentar</th>
            <th scope="col">Waktu</th>
            <th scope="col">Aksi</th> 
        </tr>
    </thead>
    <tbody>

    <?php
    require 'koneksi.php';


    $tampil = $koneksi->query("SELECT * FROM tamu ORDER BY date_created DESC");


    if(!$tampil){
        echo '<tr><td colspan="6">Terjadi kesalahan: ' . htmlspecialchars($koneksi->error) . '</td></tr>';
    } else {
        $no = 1;

        // cek apakah ada baris
        if($tampil->num_rows === 0){
            echo '<tr><td colspan="6">Data masih kosong.</td></tr>';
        } else {
            while($data = $tampil->fetch_assoc()){
                
                $id = htmlspecialchars($data['id']);
                $nama = htmlspecialchars($data['nama']);
                $email = htmlspecialchars($data['email']);
                $komentar = htmlspecialchars($data['komentar']);

                
                $waktu_raw = $data['date_created'];
                $waktu = $waktu_raw;
                if(!empty($waktu_raw) && strtotime($waktu_raw) !== false){
                    $waktu = date('d M Y H:i', strtotime($waktu_raw));
                }
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $nama ?></td>
                    <td><?= $email ?></td>
                    <td><?= $komentar ?></td>
                    <td><?= htmlspecialchars($waktu) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $id ?>" class="btn btn-warning btn-sm">Edit</a>

                        <form action="proses.php" method="post" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this record?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php
            } // end while
        } // end else rows
    } // end else query ok
    ?>
    </tbody>
</table>
