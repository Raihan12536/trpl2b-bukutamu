<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-11 col-lg-10"> 
            <div class="card shadow-lg p-4">
                <h3 class="card-title text-center mb-4">Daftar Komentar Buku Tamu</h3>
                
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" style="width: 5%;">No</th>
                            <th scope="col" style="width: 15%;">Nama</th>
                            <th scope="col" style="width: 20%;">Email</th>
                            <th scope="col">Komentar</th>
                            <th scope="col" style="width: 18%;">Waktu Input</th>
                            <th scope="col" style="width: 15%;" class="text-center">Aksi</th> 
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        include ("koneksi.php");
                        $tampil = $db->query("SELECT * FROM tamu ORDER BY date_created DESC"); 
                        $no = 1; 
                        while ($data = $tampil->fetch_assoc()) { 
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($data['nama']); ?></td>
                            <td><?php echo htmlspecialchars($data['email']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($data['komentar'])); ?></td>
                            <td><?php echo $data['date_created']; ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    <a href="edit.php?id=<?php echo $data['id']; ?>" 
                                       class="btn btn-warning btn-sm me-2">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </a>
                                    <a href="delete.php?id=<?php echo $data['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody> 
                </table>
                
                <?php if ($tampil->num_rows == 0): ?> 
                    <div class="alert alert-info text-center mt-3" role="alert">
                        Belum ada komentar di buku tamu.
                    </div>
                <?php endif; ?>

                <div class="mt-4 text-center">
                    <a href="create.php" class="btn btn-success btn-lg shadow">
                        <i class=""></i> Isi Buku Tamu Baru
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
