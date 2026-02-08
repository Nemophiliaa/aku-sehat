<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas Kesehatan Utama</title>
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
<body class="min-h-screen flex flex-col items-center">
    <main>
        <section class="container mx-auto p-5.5 py-20">
            <!-- Back Button -->
            <div>
                <a href="get-number.php" class="p-1.5 rounded-xl duration-200 transition-all hover:bg-[#D1EBFD]/50"><i class="fa-solid fa-arrow-left mb-5.5"></i></a>
            </div> 


            <div class="space-y-10">
                <!-- Main Title -->
                <div> 
                    <h1 class="text-center font-bold text-2xl mb-1.5">Faskes Tingkat Pertama</h1>
                     <p class="text-slate-500 text-center">Pilih fasilitas kesehatan dan daftarkan diri Anda</p>
                </div>
                
                <!-- Form -->
                <div class="grid gap-5.5 lg:gap-10 lg:grid-cols-3">
                    <form method="POST" class="lg:col-span-2">
                        <!-- Participant --> 
                        <div class="mb-3.5">
                            <label for="" class="font-medium block mb-1.5">Peserta</label> 
                            <input type="text" class="bg-[#F3F3F3] w-full px-5.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]">    
                        </div>

                        <!-- Choose Poli -->
                        <div class="mb-3.5">
                            <label for="" class="font-medium block mb-1.5">Pilih Poli</label> 
                            <select name="" id="" class="bg-[#F3F3F3] w-full px-5.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]"></select>    
                        </div>

                        <!-- Registration Date -->
                        <div class="mb-3.5">
                            <label for="" class="font-medium block mb-1.5">Pilih Tanggal Daftar</label> 
                            <input type="date" name="" id="" class="bg-[#F3F3F3] w-full px-5.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]">    
                        </div>

                        <!-- Choose medical personnel -->
                        <div class="mb-3.5">
                            <label for="" class="font-medium block mb-1.5">Pilih Tenaga Medis</label> 
                            <select name="" id="" class="bg-[#F3F3F3] w-full px-5.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]"></select>    
                        </div>

                        <!-- Complaint -->
                        <div class="mb-3.5">
                            <label for="" class="font-medium block mb-1.5">Keluhan</label> 
                            <textarea type="text" class="bg-[#F3F3F3] w-full resize-none px-5.5 py-2.5 outline-transparent ring-3 ring-transparent border border-slate-500/15 rounded-xl transition-all duration-200 focus:outline-[#0075F8]/15 focus:ring-[#62D0FB]"></textarea>  
                        </div>
                    </form>    

                    <!-- Location -->
                    <div class="grid gap-5.5">
                        <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 bg-white">
                            <!-- Card Header --> 
                            <header class="h-50 overflow-hidden">
                                <img src="https://asset.kompas.com/crops/fcokYwqq2McxlmLgwkYM5IYNG2E=/0x5:593x400/1200x800/data/photo/2020/03/16/5e6ee88f78835.jpg" alt="Klinik Media Fragma" class="w-full h-full object-cover object-center hover:scale-105 transition-transform duration-300">   
                            </header>

                            <!-- Card Body -->
                            <div class="px-5.5 py-4">
                                <!-- Title  -->
                                <div class="mb-4.5">
                                    <h2 class="font-bold text-lg text-slate-900">Klinik Media Fragma</h2>
                                </div>   

                                <div class="space-y-3.5 text-sm text-slate-600">  
                                    <!--  location --> 
                                    <div class="flex items-start gap-3">
                                        <i class="fa-solid fa-location-dot text-[#00B3F8] mt-0.5 flex-shrink-0"></i>
                                        <p>Jl. Gn Merbabu No 62</p>   
                                    </div>

                                    <!-- Telepon Adress -->
                                    <div class="flex items-start gap-3">
                                        <i class="fa-solid fa-phone text-[#00B3F8] mt-0.5 flex-shrink-0"></i>
                                        <p>+62 56765654</p>   
                                    </div>

                                    <!-- Open Time -->
                                    <div class="flex items-start gap-3">
                                        <i class="fa-regular fa-clock text-[#00B3F8] mt-0.5 flex-shrink-0"></i>
                                        <p>16 : 10</p>   
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer -->
                            <div class="px-5.5 py-2.5 flex items-center justify-end border-t border-slate-100">
                                <!-- Button -->
                                <a href="#" class="bg-gradient-to-r from-[#00B3F8] to-[#0075F8] text-white font-medium flex items-center gap-2 px-5 py-2.5 rounded-full cursor-pointer hover:shadow-lg hover:shadow-[#00B3F8]/40 transition-all duration-200">
                                    <i class="fa-solid fa-location-arrow text-sm"></i>
                                    Lihat Rute
                                </a>  
                            </div>
                        </div> 

                        <!-- Button -->
                        <div>
                            <button type="submit" class="bg-[#00B3F8] text-slate-100 w-full font-medium flex items-center justify-center gap-1.5 px-5.5 py-2.5 mb-3.5 ring-2 ring-[#62D0FB] rounded-xl shadow-lg shadow-[#00B3F8]/50 duration-200 transition-all cursor-pointer hover:shadow-[#00B3F8]/40">Daftar</button>  
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>