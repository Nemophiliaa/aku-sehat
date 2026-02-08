<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Antrian</title>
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
<body class="font-[poppins]">
    <!-- Main Header  -->
    <?php include __DIR__ . '/../components/main-header.php';?>

    <main>
        <section class="container mx-auto px-5.5 space-y-10 py-20">
             <!-- Main Title -->
             <div class="text-center space-y-1.5">
                 <h1 class="font-semibold text-2xl">Ambil Antrian</h1> 
                 <p class="text-slate-500">Untuk Kunjungan Lebih Efisien Tanpa Harus Menunggu Lama</p>   
             </div>

             <div class="grid lg:grid-cols-2 gap-8 items-center">
                <!-- Big Banner -->
                <div class="hidden relative lg:block">
                    <img src="../assets/image/hero-banner-image.svg" alt="" class="w-100">
                </div>

                <div class="space-y-10">
                    <!-- Buttons -->
                    <div class="grid gap-5.5">
                        <!-- primary healthcare facility -->
                        <a href="primary-facility.php" class="flex justify-between items-center px-5.5 py-3.5 gap-3.5 ring-3 ring-[#D1EBFD] border border-[#009DF6] rounded-xl cursor-pointer">
                            <span>
                                <i class="fa-solid fa-utensils"></i>
                                Faskes Tingkat Pertama
                            </span> 

                            <i class="fa-solid fa-angle-right"></i>
                        </a>
                        
                        <!-- advanced healthcare facility -->
                        <a href="" class="flex justify-between items-center px-5.5 py-3.5 gap-3.5 ring-3 ring-[#E1F5DE] rounded-xl cursor-pointer">
                            <span>
                                <i class="fa-solid fa-stethoscope"></i>
                                Faskes Tingkat Lanjut
                            </span> 

                            <i class="fa-solid fa-angle-right"></i>
                        </a> 
                    </div> 

                    <div class="bg-[#FFF9E8] w-full flex items-center justify-center px-5.5 py-3.5 ring-3 ring-[#FFFAF2] border border-[#FADAB9] rounded-xl">
                        Login Terlebih Dahulu Untuk Mengambil Antrian
                    </div>
                </div>
            </div>
         </section>
    </main>    

    <!-- Main Footer -->
    <?php include __DIR__ . '/../components/main-footer.php';?>

    <script src="/aku-sehat/js/app.js" type="module"></script>
</body>
</html>