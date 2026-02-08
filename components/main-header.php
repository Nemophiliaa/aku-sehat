<header class="sticky top-0 left-0 z-50">
    <nav class="bg-[#F3FEFB] w-full flex items-center justify-between p-5.5 border-b border-slate-500/15 lg:gap-5.5">
        <!-- Brand -->
        <div class="flex items-center gap-3.5">
            <!-- Personal Brand -->
            <div class="flex items-center gap-3.5">
                <!-- Logo --> 
                <div>
                    <img src="../assets/image/personal-brand-logo.svg" alt="">
                </div>

                <!-- Title -->
                <div>
                    <h1 class="font-bold text-2xl hidden md:block">Akusehat</h1>
                </div>
            </div>
            <!-- Line -->
            <div class="h-10 border border-slate-900/50"></div> 
            <!-- Kemenkes Brand --> 
            <div>
                <img src="../assets/image/kemenkes-image.svg" alt="">
            </div>
        </div> 
        <!-- Toggle Bars (Mobile) -->
        <div>
            <button id="openToggle" type="button" aria-label="Open Toggle" class="text-2xl p-1.5 outline-transparent outline-2 rounded-xl cursor-pointer focus:outline-[#66D1FB] lg:hidden">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        <!-- Sidebar (Mobile) -->
        <div id="sidebar" class="animate__animated animate__fadeInRight animate__faster bg-white min-h-screen w-75 hidden  fixed right-0 top-0 z-100 border-l border-slate-500/15 rounded-tl-3xl lg:hidden">
            <!-- Sidebar Header -->
            <header class="flex items-center justify-between px-5.5 py-10 border-b border-slate-500/15">
                <!-- Brand --> 
                <div class="flex items-center gap-3.5">
                    <!-- Logo --> 
                    <div>
                        <img src="../assets/image/personal-brand-logo.svg" alt="">
                    </div>
                
                    <!-- Title -->
                    <div>
                        <h1 class="font-bold text-2xl">Akusehat</h1>
                    </div>
                </div>
                <!-- Close Toggle -->
                <div>
                    <button id="closeToggle" type="button" aria-label="Open Toggle" class="text-2xl p-1.5 outline-transparent outline-2 rounded-xl cursor-pointer focus:outline-[#66D1FB] lg:hidden">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </header>
            <!-- Sidebar Body -->
            <div class="py-10 p-5.5">
                <ul class="space-y-5.5">
                    <li><a href="/aku-sehat/pages/home.php" class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Beranda</a></li>
                    <li><a href="#" class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Artikel Kesehatan</a></li>
                    <li><a href="/aku-sehat/pages/get-number.php" class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Ambil Antrian</a></li>
                    <li><a href="#" class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Fasilitas Kesehatan</a></li>
                </ul>
            </div>
        </div>
        <!-- Navigation Link -->
        <ul class="w-[55%] hidden lg:flex lg:justify-between lg:items-center">
            <li><a href="/aku-sehat/pages/home.php" class="font-medium">Beranda</a></li>
            <li><a href="#" class="font-medium">Artikel Kesehatan</a></li>
            <li><a href="/aku-sehat/pages/get-number.php" class="font-medium">Ambil Antrian</a></li>
            <li><a href="#" class="font-medium">Fasilitas Kesehatan</a></li>
        </ul>
        <!-- Login Button -->
        <div class="hidden lg:block">
            <a href="" class="bg-[#00B3F8] text-slate-100 font-medium flex items-center justify-center gap-1.5 px-5.5 py-2.5 ring-2 ring-[#62D0FB] rounded-xl shadow-lg shadow-[#00B3F8]/50 duration-200 transition-all cursor-pointer hover:shadow-[#00B3F8]/40"> 
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Masuk
            </a>
        </div>
    </nav> 
</header>