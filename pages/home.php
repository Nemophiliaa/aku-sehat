<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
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
        <div class="container mx-auto px-5.5 space-y-35 transition-all duration-200 py-15 md:space-y-40 md:py-20 lg:py-25">
            <!-- Hero Section Start -->
            <section>
                <!-- Hero -->
                <div class="lg:flex relative lg:justify-between lg:items-center"> 
                    <!-- Bubble (Mobile)-->
                    <div class="bg-[#DCFCE7] h-50 w-50 blur-2xl rounded-full absolute -z-50 top-0 right-0 -translate-y-15 translate-x-10 lg:hidden"></div>

                    <!-- Hero Description -->
                    <div class="space-y-10">
                        <!-- Big Title -->
                        <div>
                            <h1 class="font-bold max-w-xl text-3xl mb-3.5 duration-200 transition-all md:text-4xl lg:text-5xl">Layanan Kesehatan Terpercaya</h1>
                            <p class="text-[#0D9488] font-bold text-2xl mb-5.5 duration-200 transition-all md:text-3xl">Untuk Kehidupan Lebih Sehat</p>
                            <p class="text-slate-500">Memberikan pelayanan medis profesional dengan tenaga ahli, fasilitas modern demi mewujudkan masyarakat yang sehat, aman, dan sejahtera.</p>
                        </div> 
    
                        <!-- Navigations --> 
                        <div class="flex flex-col items-start gap-5.5 md:flex-row md:items-center">
                            <a href="" class="bg-linear-to-b/oklch from-[#00E58D] to-[#00C278] text-white font-semibold px-5.5 py-3.5 ring-3 ring-[#CFF4E5] rounded-xl shadow-lg shadow-green-400/50 hover:shadow-green-400/70 transition-all duration-200">Cek Artikel Kesehatan</a>     
                            <a href="" class="bg-white flex items-center justify-center px-5.5 py-3.5 ring-3 ring-slate-100 border-2 border-slate-500/15 rounded-xl">Temukan Faskes</a>                   
                        </div> 
                    </div>

                    <!-- Hero Image --> 
                    <div class="hidden relative lg:block">
                        <!-- Bubble --> 
                        <img src="../assets/image/banner-image.svg" alt="banner-image">
                        <div class="bg-[#DCFCE7] h-100 w-100 blur-2xl rounded-full absolute -z-50 left-2/3 top-1/2 -translate-x-1/2 -translate-y-1/3"></div>
                    </div>
                </div>
            </section>
            <!-- Hero Section End --> 

            <!-- Why Choose Section Start -->
            <section>
                <div>
                    <!-- Main Title -->
                    <div class="text-center mb-15.5 max-w-2xl mx-auto">
                        <h1 class="font-bold text-2xl mb-3.5 transition-all duration-200 md:text-3xl">Why Choose Akusehat?</h1>
                        <p class="text-slate-500 ">Komitmen kami adalah memberikan perawatan terbaik dengan tenaga medis berpengalaman dan fasilitas modern.</p>
                    </div>

                    <!-- Card Container --> 
                    <div class="grid gap-5.5 lg:grid-cols-3">
                        <!-- Article Card -->
                        <div class="bg-white text-center px-5.5 py-7.5 space-y-5.5 shadow-md shadow-[#417FFF]/50 rounded-xl">
                            <!-- Header Card -->
                            <header>
                                <div>
                                    <!-- Icon --> 
                                    <div class="bg-[#DBEAFE] mx-auto flex items-center justify-center h-13 w-13 mb-5.5 rounded-xl lg:w-15 lg:h-15">
                                        <img src="../assets/icon/health-icon.svg"  alt="" class="w-8 lg:text-base">
                                    </div>

                                    <h1 class="text-lg font-semibold transition-all duration-200 md:text-xl">Artikel Kesehatan</h1>
                                </div> 
                            </header>

                            <!-- Body Card -->
                            <div>
                                <p class="text-slate-500">Artikel kesehatan kami menyajikan informasi terpercaya seputar pola hidup sehat, pencegahan penyakit, dan tips menjaga kebugaran untuk Anda dan keluarga anda</p>
                            </div>
                        </div>

                        <!-- take a number Card -->
                        <div class="bg-linear-to-t/oklch from-[#FFEEC3] via-[#FFFBF0] to-[#FFFEFC] text-center py-5.5 px-7.5 space-y-5.5 shadow-sm shadow-[#FFD25F]/50 border border-[#FFD25F]/75 rounded-xl">
                            <!-- Header Card -->
                            <header>
                                <div>
                                    <!-- Icon --> 
                                    <div class="bg-[#FFEDD5] mx-auto flex items-center justify-center h-13 w-13 mb-5.5 rounded-xl lg:w-15 lg:h-15">
                                        <img src="../assets/icon/medical-icon.svg"  alt="" class="w-8 lg:text-base">
                                    </div>

                                    <h1 class="text-lg font-semibold transition-all duration-200 md:text-xl">Ambil Antrian</h1>
                                </div> 
                            </header>

                            <!-- Body Card -->
                            <div>
                                <p class="text-slate-500">Kami menyediakan layanan pemeriksaan kesehatan lengkap untuk membantu Anda mengetahui kondisi tubuh sejak dini. Dengan proses yang mudah, aman, dan nyaman, kesehatan Anda menjadi prioritas kami.</p>
                            </div>
                        </div>

                        <!--  -->
                        <div class="bg-linear-to-t/oklch from-[#90FFEB] via-[#E9FFFB] to-[#FFFEFC] text-center py-5.5 px-7.5 space-y-5.5 shadow-sm shadow-[#5FFFF5]/50 border border-[#5FFFF5]/75 rounded-xl">
                            <!-- Header Card -->
                            <header>
                                <div>
                                    <!-- Icon --> 
                                    <div class="bg-[#CCFBF1] mx-auto flex items-center justify-center h-13 w-13 mb-5.5 rounded-xl lg:w-15 lg:h-15">
                                        <img src="../assets/icon/medical-icon.svg"  alt="" class="w-8 lg:text-base">
                                    </div>

                                    <h1 class="text-lg font-semibold transition-all duration-200 md:text-xl">Ambil Antrian</h1>
                                </div> 
                            </header>

                            <!-- Body Card -->
                            <div>
                                <p class="text-slate-500">Kami menyediakan layanan pemeriksaan kesehatan lengkap untuk membantu Anda mengetahui kondisi tubuh sejak dini. Dengan proses yang mudah, aman, dan nyaman, kesehatan Anda menjadi prioritas kami.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Why Choose Section End -->

            <!-- Article Section --> 
            <section>
                   <!-- Main Title -->
                    <div class="text-center mb-15.5 max-w-2xl mx-auto">
                        <h1 class="font-bold text-2xl mb-3.5 transition-all duration-200 md:text-3xl">Artikel Kesehatan</h1>
                        <p class="text-slate-500 ">Tips dan edukasi kesehatan untuk Anda dan keluarga.</p>
                    </div> 

                    <!-- Catagory Buttons --> 
                    <div>
                           
                    </div>
            </section>
        </div>
    </main>

    <!-- Main Footer -->
    <?php include __DIR__ . '/../components/main-footer.php';?>

    <script src="/aku-sehat/js/app.js" type="module"></script>
</body>
</html>