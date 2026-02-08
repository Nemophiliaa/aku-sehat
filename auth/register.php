<?php
include '../config/connect.php';

if (isset($_POST['nik'])) {

    $nik      = $_POST['nik'];
    $nama     = $_POST['nama'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password != $confirm) {
        echo "<script>alert('Password tidak sama');</script>";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (nik, nama, password) 
                  VALUES ('$nik', '$nama', '$hash')";
        $result = mysqli_query($conn, $query);

        if ($result) {
             echo "Login berhasil";
            header("Location: ../auth/login.php");
            exit;
        } else {
            echo "<script>alert('Register gagal');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Tailwind CDN --> 
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Animate CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Font Google CDN --> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body class="font-[poppins] min-h-screen flex flex-col justify-center">
    <main>
        <section class="w-[90%] mx-auto max-w-md">
            <div class="bg-white p-7.5 relative border border-slate-500/15 shadow-sm rounded-xl">

                <div class="text-center space-y-3.5 mb-10">
                    <h1 class="font-bold text-xl">Selamat Datang Di <span class="text-[#00B3F8]">Akusehat</span></h1>
                    <p class="text-slate-500 text-sm">Silahkan Isi Data Diri Anda Dengan Sesuai</p>
                </div>

                <form method="POST">     

                    <div class="mb-3.5">
                        <label class="font-medium block mb-1.5">Nomor Induk Kepundudukan (NIK)</label>
                        <div class="relative">
                            <i class="fa-regular fa-address-card text-lg absolute -translate-y-1/2 top-1/2 left-5"></i>
                            <input type="text" name="nik" required
                            class="bg-[#F3F3F3] w-full px-15.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]">
                        </div>
                    </div>

                    <div class="mb-5.5">
                        <label class="font-medium block mb-1.5">Nama Lengkap</label>
                        <div class="relative">
                            <i class="fa-regular fa-user text-lg absolute -translate-y-1/2 top-1/2 left-5"></i>
                            <input type="text" name="nama" required
                            class="bg-[#F3F3F3] w-full px-15.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]">
                        </div>
                    </div>

                    <div class="mb-5.5">
                        <label class="font-medium block mb-1.5">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock text-lg absolute -translate-y-1/2 top-1/2 left-5"></i>
                            <input type="password" name="password" required
                            class="bg-[#F3F3F3] w-full px-15.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]">
                        </div>
                    </div>

                    <div class="mb-5.5">
                        <label class="font-medium block mb-1.5">Konfirmasi Password</label>
                        <input type="password" name="confirm" required
                        class="bg-[#F3F3F3] w-full px-5.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]">
                    </div>

                    <div>
                        <button type="submit"
                        class="bg-[#00B3F8] text-slate-100 w-full font-medium flex items-center justify-center gap-1.5 px-5.5 py-2.5 mb-3.5 ring-2 ring-[#62D0FB] rounded-xl shadow-lg shadow-[#00B3F8]/50 duration-200 transition-all cursor-pointer hover:shadow-[#00B3F8]/40">
                        Masuk Sekarang</button>  
                        <p class="text-slate-500 text-sm text-center">Sudah Punya Akun? 
                        <a href="login.php" class="text-slate-900 font-medium">Masuk Sekarang</a></p> 
                    </div>

                </form>
            </div>  
        </section>
    </main>
</body>
</html>
