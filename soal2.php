<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['nama'])) {
        $_SESSION['nama'] = $_POST['nama'];
        $step = 2;
    } elseif (isset($_POST['umur'])) {
        $_SESSION['umur'] = $_POST['umur'];
        $step = 3;
    } elseif (isset($_POST['hobi'])) {
        $_SESSION['hobi'] = $_POST['hobi'];
        $step = 4;
    }
} else {
    $step = 1;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Soal 2</title>
</head>

<body>
    <?php if ($step == 1): ?>
        <form method="post">
            <label>Nama Anda :</label>
            <input type="text" name="nama" required>
            <br><br>
            <input type="submit" value="SUBMIT">
        </form>

    <?php elseif ($step == 2): ?>
        <form method="post">
            <label>Umur Anda :</label>
            <input type="number" name="umur" required>
            <br><br>
            <input type="submit" value="SUBMIT">
        </form>

    <?php elseif ($step == 3): ?>
        <form method="post">
            <label>Hobi Anda :</label>
            <input type="text" name="hobi" required>
            <br><br>
            <input type="submit" value="SUBMIT">
        </form>

    <?php elseif ($step == 4): ?>
        <h3>Data Anda:</h3>
        <p>Nama: <?php echo $_SESSION['nama']; ?></p>
        <p>Umur: <?php echo $_SESSION['umur']; ?></p>
        <p>Hobi: <?php echo $_SESSION['hobi']; ?></p>
    <?php endif; ?>

</body>

</html>