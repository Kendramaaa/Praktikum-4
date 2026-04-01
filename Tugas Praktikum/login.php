<?php
require 'koneksi.php';

$error = '';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $stmt = mysqli_prepare($conn, "SELECT username, password FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['password'])) {
                header("Location: dashboard.php?user=" . urlencode($username));
                exit();
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - Agrilink ID</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
 </head>

<body>
    <nav>
        <div class="navbar">
            <h2 class="logo">
                <a href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-leaf-fill" viewBox="0 0 16 16">
                        <path d="M1.4 1.7c.217.289.65.84 1.725 1.274 1.093.44 2.885.774 5.834.528 2.02-.168 3.431.51 4.326 1.556C14.161 6.082 14.5 7.41 14.5
                        8.5q0 .344-.027.734C13.387 8.252 11.877 7.76 10.39 7.5c-2.016-.288-4.188-.445-5.59-2.045-.142-.162-.402-.102-.379.112.108.985 1.104 1.82 1.844
                        2.308 2.37 1.566 5.772-.118 7.6 3.071.505.8 1.374 2.71.75 4.292.07.298-.066.611-.354.715a.7.7 0 0 1-.161.042 1 1 0 0 1-1.08-.794c-.13-.97-.396-1.913-.868-2.77C12.173
                        13.386 10.565 14 8 14c-1.854 0-3.32-.544-4.45-1.435-1.124-.887-1.566-2.072-1.566-3.376 0-1.25.431-2.457 1.206-3.415.753-.93 1.84-1.55
                        3.09-1.801.124-.025.13-.195.008-.231C4.853.52
                        3.167 3.535 1.85 4.292c-.22.127-.473-.082-.378-.312.443-1.082 1.34-2.14 2.684-2.836A3 3 0 0 1 1.4 1.7"/>
                    </svg> Agrilink ID
                </a>
            </h2>
            <ul class="menu">
                <li><a href="#">Cuaca</a></li>
                <li><a href="#">Edukasi</a></li>
                <li><a href="#" class="active">Masuk</a></li>
                <li><a href="register.php">Daftar</a></li>
            </ul>
        </div>
    </nav>

    <div class="wrapper">
        <form action="" method="post">
            <h1>Login</h1>
            <?php if ($error): ?>
                <div class="msg-box"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required>
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
                <i class='bx bxs-lock-alt'></i>
            </div>
            <button type="submit" name="login" class="btn">Login</button>
            <div class="register-link">
                <p>Belum punya akun? <a href="register.php">Register</a></p>
            </div>
        </form>
    </div>
</body>

</html>