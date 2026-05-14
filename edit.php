<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

$stmt_get = $conn->prepare("SELECT nama FROM users WHERE id = ?");
$stmt_get->bind_param("i", $id);
$stmt_get->execute();
$result = $stmt_get->get_result();

if ($result->num_rows === 0) {
    header("Location: dashboard.php");
    exit();
}

$user = $result->fetch_assoc();
$nama_lama = $user['nama'];
$stmt_get->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_baru = trim($_POST['nama']);
    $password_input = $_POST['password'];

    if (!empty($nama_baru) && !empty($password_input)) {
        $hashed_password = password_hash($password_input, PASSWORD_BCRYPT);

        $stmt_update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
        $stmt_update->bind_param("ssi", $nama_baru, $hashed_password, $id);

        if ($stmt_update->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Terjadi kesalahan saat memperbarui data.";
        }
        $stmt_update->close();
    } else {
        echo "Nama dan Password tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>
    
    <form method="POST" action="">
        <label>Nama Pengguna:</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($nama_lama); ?>" required><br><br>
        
        <label>Password Baru:</label><br>
        <input type="password" name="password" placeholder="Masukkan password baru" required><br><br>
        
        <button type="submit">Perbarui Data</button>
        <a href="dashboard.php"><button type="button">Batal</button></a>
    </form>
</body>
</html>