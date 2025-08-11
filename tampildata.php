<?php
// Sertakan koneksi
require 'koneksi.php';

// Hapus data jika terdapat parameter id
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM contact WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header("Location: tampildata.php"); // Redirect kembali ke tampildata.php
    exit;
}

// Ambil data dari tabel contact
$stmt = $pdo->query("SELECT * FROM contact");
$contact = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesan Masuk</title>
    <link rel="stylesheet" href="css/styles2.css">
    <style>@import url('https://fonts.googleapis.com/css2?family=Indie+Flower&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');</style>
</head>

<body>
    <div class="container">
        <section>
            <h1>Daftar Pesan Masuk</h1>
            <table>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Aksi</th>
                </tr>
                <?php if (!empty($contact)): ?>
                <?php foreach ($contact as $row): ?>
                <tr class="contact-item">
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                    <td>
                        <!-- Tautan Edit mengarahkan ke edit.php dengan parameter ID data -->
                        <a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <!-- Tautan Delete menambahkan parameter ID untuk dihapus -->
                        <a class="delete" href="tampildata.php?id=<?php echo $row['id']; ?>"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr class="contact-item">
                    <td colspan="4">Tidak ada pesan masuk.</td>
                </tr>
                <?php endif; ?>
            </table>
        </section>
    </div>
</body>
</html>
