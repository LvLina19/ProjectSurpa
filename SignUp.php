<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Satpam</title>
    <link rel="stylesheet" href="percantik.css">
    
</head>

<body>
    <div class="login-container">
        <div class="login-box">
            <h2>DAFTAR KODE SATPAM</h2>
            <div class="logo-container">
                <img src="img/logo.png" alt="Politeknik Caltex Riau">
            </div>
            <?php
            if (isset($_GET['error'])) {
                echo '<p class="error">' . htmlspecialchars($_GET['error']) . '</p>';
            }
            ?>
            <form method="post" action="index.php?page=insertUserName">
                <div class="input-group">
                    <label for="kode_satpam">Kode Satpam</label>
                    <input type="text" name="kode_satpam" placeholder="Masukkan Kode Satpam" required>
                </div>
                <div class="input-group">
                    <label for="nama_satpam">Nama Satpam</label>
                    <input type="text" name="nama_satpam" placeholder="Masukkan Nama Satpam" required>
                </div>
                <div class="input-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" name="password" placeholder="Kata Sandi" required>
                </div>
                <button type="submit">Masuk</button>
            </form>
        </div>

        <div class="image-container">
            <img src="img/form.png" alt="Packages Image">
        </div>
    </div>
</body>

</html>