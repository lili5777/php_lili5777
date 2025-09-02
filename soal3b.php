<?php
$conn = new mysqli("localhost", "root", "", "testdb");

$nama = $_GET['nama'] ?? '';
$alamat = $_GET['alamat'] ?? '';
$hobi = $_GET['hobi'] ?? '';

if ($nama || $alamat || $hobi) {
    $where = [];
    $params = [];

    if ($nama) {
        $where[] = "p.nama LIKE ?";
        $params[] = "%$nama%";
    }
    if ($alamat) {
        $where[] = "p.alamat LIKE ?";
        $params[] = "%$alamat%";
    }
    if ($hobi) {
        $where[] = "h.hobi LIKE ?";
        $params[] = "%$hobi%";
    }

    $sql = "SELECT p.nama, p.alamat, COALESCE(GROUP_CONCAT(h.hobi SEPARATOR ', '), 'Tidak ada hobi') as hobi
            FROM person p LEFT JOIN hobi h ON p.id = h.person_id
            WHERE " . implode(" AND ", $where) . " GROUP BY p.id";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat("s", count($params)), ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Pencarian Person</title>
</head>

<body>
    <h2>Cari Data Person</h2>

    <form method="get">
        Nama: <input type="text" name="nama" value="<?= $nama ?>"><br><br>
        Alamat: <input type="text" name="alamat" value="<?= $alamat ?>"><br><br>
        Hobi: <input type="text" name="hobi" value="<?= $hobi ?>"><br><br>
        <input type="submit" value="CARI">
    </form>

    <?php if (isset($result) && $result->num_rows > 0): ?>
        <h3>Hasil Pencarian:</h3>
        <table border="1">
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Hobi</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['alamat'] ?></td>
                    <td><?= $row['hobi'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php elseif (isset($result)): ?>
        <p>Tidak ada data ditemukan.</p>
    <?php endif; ?>
</body>

</html>