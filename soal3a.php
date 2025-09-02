<?php
$conn = new mysqli("localhost", "root", "", "testdb");

$sql = "SELECT p.id, p.nama, p.alamat, 
               COALESCE(GROUP_CONCAT(h.hobi SEPARATOR ', '), 'Tidak ada hobi') as hobi
        FROM person p
        LEFT JOIN hobi h ON p.id = h.person_id
        GROUP BY p.id, p.nama, p.alamat";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Person</title>
</head>

<body>
    <h2>Data Person & Hobi</h2>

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
</body>

</html>