<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_GET['hapus']) && $_SESSION['nama'] === "admin") {
    $id = intval($_GET['hapus']);

    $query = "DELETE FROM users WHERE id = $id";
    mysqli_query($conn, $query);

    $stmt_hapus = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt_hapus->bind_param("i", $id);
    $stmt_hapus->execute();
    $stmt_hapus->close();
    
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang di Dashboard</h2>
    <p>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>

    <?php if ($_SESSION['nama'] === 'admin'): ?>
        <h3>Manajemen Pengguna</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = $conn->query("SELECT id, nama FROM users");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                echo "<td>
                        <a href='edit.php?id=" . $row['id'] . "'><button>Edit</button></a>
                        <a href='dashboard.php?hapus=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus?\");'><button>Hapus</button></a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
    <?php endif; ?>

    <a href="logout.php"><button>Logout</button></a>
</body>
</html>