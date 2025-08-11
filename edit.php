<?php
require 'koneksi.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM contact WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $contact = $stmt->fetch();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $userMessage = htmlspecialchars($_POST['message']);
    $stmt = $pdo->prepare("UPDATE contact SET name = :name, email = :email, message = :message WHERE id = :id");
    $stmt->execute(['name' => $name, 'email' => $email, 'message' => $userMessage, 'id' => $_GET['id']]);
    header("Location: tampildata.php"); // Mengarahkan ke tampildata.php
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link rel="stylesheet" href="css/styles3.css">
    <style>@import url('https://fonts.googleapis.com/css2?family=Indie+Flower&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');</style>
</head>
<body>
    <div class="container">
        <h1>Edit Data</h1>
        <form method="POST">
            <label for="name">Nama</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($contact['name']); ?>" required>
            <label for="email">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($contact['email']); ?>" required>
            <label for="message">Pesan</label>
            <textarea name="message" required><?php echo htmlspecialchars($contact['message']); ?></textarea>
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
