<?php
require 'koneksi.php';

$currentUser = isset($_GET['user']) ? $_GET['user'] : 'Guest';

$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $res_edit = mysqli_query($conn, "SELECT * FROM data_barang WHERE id = '$id_edit'");
    $edit_data = mysqli_fetch_assoc($res_edit);
}

// --- PROSES CRUD ---

if (isset($_POST['add'])) {
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $query = "INSERT INTO data_barang (nama_barang, kategori, harga, `stok (kg)`, deskripsi) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssiis", $nama_barang, $kategori, $harga, $stok, $deskripsi);
        mysqli_stmt_execute($stmt);
        header("Location: dashboard.php?user=" . urlencode($currentUser));
        exit();
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id']; 
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $query = "UPDATE data_barang SET nama_barang=?, kategori=?, harga=?, `stok (kg)`=?, deskripsi=? WHERE id=?";

    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssiisi", $nama_barang, $kategori, $harga, $stok, $deskripsi, $id);

        if (mysqli_stmt_execute($stmt)) {
        
            header("Location: dashboard.php?user=" . urlencode($currentUser));
            exit();
        } else {
            echo "Gagal Update: " . mysqli_stmt_error($stmt);
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM data_barang WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: dashboard.php?user=" . urlencode($currentUser));
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM data_barang");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Agrilink ID</title>
    <link rel="stylesheet" href="style1.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Halo, <span style="color:green;"><?php echo htmlspecialchars($currentUser); ?></span>!</h1>
            <a href="login.php" style="text-decoration:none; color:#333; font-weight:bold;">Keluar</a>
        </div>

        <div class="form-container">
            <h3><?php echo $edit_data ? "Edit Produk: " . $edit_data['Nama_Barang'] : "Tambah Produk Baru"; ?></h3>

            <form action="dashboard.php?user=<?php echo urlencode($currentUser); ?>" method="post">

                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_data['Id']; ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <input type="text" name="nama_barang" placeholder="Nama Produk"
                        value="<?php echo $edit_data['nama_barang'] ?? ''; ?>" required>

                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $options = ["Sayuran", "Buah", "Beras & Biji Bijian", "Pupuk"];
                        foreach ($options as $opt) {
                            $selected = ($edit_data && $edit_data['kategori'] == $opt) ? 'selected' : '';
                            echo "<option value='$opt' $selected>$opt</option>";
                        }
                        ?>
                    </select>

                    <input type="number" name="harga" placeholder="Harga (Rp)"
                        value="<?php echo $edit_data['harga'] ?? ''; ?>" required>

                    <input type="number" name="stok" placeholder="Jumlah Stok"
                        value="<?php echo $edit_data['stok (kg)'] ?? ''; ?>" required>

                    <div class="full-width">
                        <textarea name="deskripsi" rows="3" placeholder="Deskripsi"
                            required><?php echo $edit_data['deskripsi'] ?? ''; ?></textarea>
                    </div>
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn-submit btn-update">Simpan Perubahan</button>
                    <a href="dashboard.php?user=<?php echo urlencode($currentUser); ?>"
                        style="display:block; text-align:center; margin-top:10px; text-decoration:none; color:gray;">Batal
                        Edit</a>
                <?php else: ?>
                    <button type="submit" name="add" class="btn-submit btn-add">Simpan Produk Baru</button>
                <?php endif; ?>
            </form>
        </div>

        <h3>Daftar Inventaris Agrilink</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['Nama_Barang']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['Kategori']); ?></td>
                        <td>Rp <?php echo number_format($row['Harga'], 0, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($row['Stok (kg)']); ?> Kg</td>
                        <td><?php echo htmlspecialchars($row['Deskripsi']); ?></td>
                        <td>
                            <a href="dashboard.php?user=<?php echo urlencode($currentUser); ?>&edit=<?php echo $row['Id']; ?>"
                                class="btn-edit">Edit</a>

                            <a href="dashboard.php?user=<?php echo urlencode($currentUser); ?>&delete=<?php echo $row['Id']; ?>"
                                class="btn-del" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>