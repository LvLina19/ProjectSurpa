<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penerimaan Paket</title>
    <link rel="stylesheet" href="percantik.css">
    
</head>

<body>
    <div class="login-container">
        <div class="login-box">
            <h2>LOGIN PENERIMAAN PAKET</h2>
            <div class="logo-container">
                <img src="img/logo.png" alt="Politeknik Caltex Riau">
            </div>
            <?php
            if (isset($_GET['error'])) {
                echo '<p class="error">' . htmlspecialchars($_GET['error']) . '</p>';
            }
            ?>
            <form method="post" action="prosesLoginUser.php">
                <div class="input-group">
                    <label for="kode_satpam">Kode Satpam</label>
                    <input type="text" name="kode_satpam" placeholder="Masukkan Kode Satpam" required>
                </div>
                <div class="input-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" name="password" placeholder="Kata Sandi" required>
                </div>
                <button type="submit">Masuk</button>
            </form>
            <h5>Belum ada akun? <a href="SignUp.php">Daftar!</a></h5>
        </div>

        <div class="image-container">
            <img src="img/form.png" alt="Packages Image">
        </div>
    </div>
</body>

</html>