<?php
session_start();
include "includes/koneksi.php";

if(isset($_POST['register'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // cek email sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    if(mysqli_num_rows($cek) > 0){
        $error = "Email sudah terdaftar!";
    } else {

        // default role user
        $role = "user";

        mysqli_query($conn, "
        INSERT INTO users (username, email, password, role)
        VALUES ('$nama','$email','$password','$role')
        ");

        echo "<script>
        alert('Registrasi berhasil!');
        window.location='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width:400px;">

<h3 class="text-center mb-3">Register</h3>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="register" class="btn btn-success w-100">Register</button>

</form>

<p class="text-center mt-3">
Sudah punya akun? <a href="login.php">Login</a>
</p>

</div>

</body>
</html>