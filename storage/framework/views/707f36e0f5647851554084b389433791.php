<section id="experience-section"
    class="relative z-40 min-h-screen w-full bg-stone-950 text-stone-100 flex flex-col justify-between py-20 overflow-hidden shadow-[0_-20px_50px_rgba(0,0,0,0.8)] rounded-t-3xl md:rounded-t-[3rem]">


    <!-- 1. Central Heritage & Floating Cards Container -->
    <div
        class="relative max-w-6xl mx-auto w-full py-16 md:py-28 px-6 flex items-center justify-center min-h-[450px] md:min-h-[550px]">

        <!-- Floating Tilted Image Cards -->
        <!-- Card 1: Top-Left -->
        <div
            class="floating-card absolute -top-4 left-4 md:top-2 md:left-12 -rotate-12 w-28 md:w-44 aspect-square rounded-2xl overflow-hidden border-2 border-stone-600/60 shadow-2xl cursor-pointer group z-10 transition-all duration-500">
            <img src="<?php echo e(asset('assets/collections/wall-unit.webp')); ?>" alt="Craftsman at Work"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>

        <!-- Card 2: Top-Center -->
        <div
            class="floating-card absolute -top-12 left-1/2 -translate-x-1/2 -rotate-6 w-24 md:w-36 aspect-square rounded-2xl overflow-hidden border-2 border-stone-600/60 shadow-2xl cursor-pointer group z-10 transition-all duration-500">
            <img src="<?php echo e(asset('assets/foot.webp')); ?>" alt="Factory Precision"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>

        <!-- Card 3: Top-Right -->
        <div
            class="floating-card absolute -top-4 right-4 md:top-4 md:right-16 rotate-12 w-32 md:w-48 aspect-square rounded-2xl overflow-hidden border-2 border-stone-600/60 shadow-2xl cursor-pointer group z-10 transition-all duration-500">
            <img src="<?php echo e(asset('assets/collections/living-room-main.webp')); ?>" alt="Joinery Assembly"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>

        <!-- Card 4: Bottom-Left -->
        <div
            class="floating-card absolute -bottom-6 left-2 md:-bottom-2 md:left-16 -rotate-12 w-32 md:w-48 aspect-square rounded-2xl overflow-hidden border-2 border-stone-600/60 shadow-2xl cursor-pointer group z-10 transition-all duration-500">
            <img src="<?php echo e(asset('assets/projects/umaiha/conso2.webp')); ?>" alt="Hand Finishing"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>

        <!-- Card 5: Bottom-Right -->
        <div
            class="floating-card absolute -bottom-6 right-2 md:-bottom-2 md:right-16 rotate-15 w-28 md:w-44 aspect-square rounded-2xl overflow-hidden border-2 border-stone-600/60 shadow-2xl cursor-pointer group z-10 transition-all duration-500">
            <img src="<?php echo e(asset('assets/projects/umaiha/photo_2026-08-21_08-01-05.webp')); ?>" alt="Site Installation"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>

        <!-- Main Heritage Central Title -->
        <div class="text-center relative z-20 max-w-4xl mx-auto px-4">
            <h2 id="heritage-title"
                class="font-display font-black text-4xl sm:text-6xl md:text-7xl lg:text-8xl tracking-tight text-white uppercase leading-[0.95] drop-shadow-2xl">
                SINCE 1990 <br class="hidden sm:inline" />
                <span class="text-[#8c7b6d] inline-block my-2">36+ YEARS</span> <br class="hidden sm:inline" />
                OF EXCELLENCE
            </h2>
            <p
                class="mt-6 text-stone-400 font-sans text-xs md:text-sm tracking-widest uppercase font-medium max-w-md mx-auto">
                Enduring Craftsmanship • Architectural Furniture • Institutional Excellence
            </p>
        </div>
    </div>

    <!-- 2. Bottom Partner & Client Logo Strip -->
    <div class="w-full mt-16 md:mt-24 pt-8 border-t border-stone-800/80 bg-stone-950/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 mb-6">
            <span class="text-stone-500 font-sans font-semibold text-xs tracking-[0.25em] uppercase block text-center">
                Trusted by Leading Institutions & Clients Across Nigeria
            </span>
        </div>

        <!-- Continuous Logo Marquee -->
        <div class="w-full overflow-hidden py-6">
            <div class="flex items-center gap-4 md:gap-6 w-max animate-marquee" id="logo-marquee">

                <!-- Logo Card 1: Geviti style -->
                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span class="text-stone-200 font-display font-extrabold text-xl md:text-2xl tracking-tight">ALPHA
                        MORGAN </span>
                </div>

                <!-- Logo Card 2: RCCG style -->
                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span class="font-display font-bold text-xl md:text-2xl">
                        <span class="text-[#4285F4]">R</span><span class="text-[#EA4335]">C</span><span
                            class="text-[#FBBC05]">C</span><span class="text-[#4285F4]">G</span>


                </div>

                <!-- Logo Card 3: NHIS style -->
                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span
                        class="text-stone-300 font-sans font-bold text-xs md:text-sm tracking-[0.2em] uppercase">NHIS</span>
                </div>

                <!-- Logo Card 4: Nolana style -->
                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span class="text-stone-100 font-display font-semibold text-xl md:text-2xl tracking-wider"><span
                            class="text-indigo-400">N</span>olana</span>
                </div>

                <!-- Logo Card 5: Virgin style -->
                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span
                        class="text-red-500 font-serif italic font-black text-2xl md:text-3xl tracking-tighter">Virgin</span>
                </div>

                <!-- Logo Card 6: Aqua style -->
                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <div class="flex items-center gap-2 text-stone-200 font-display font-semibold text-lg md:text-xl">
                        <span class="text-stone-400">&bull;</span>
                        <span>Aqua</span>
                    </div>
                </div>

                <!-- DUPLICATES FOR INFINITE LOOP MARQUEE -->
                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span
                        class="text-stone-200 font-display font-extrabold text-xl md:text-2xl tracking-tight">Geviti.</span>
                </div>

                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span class="font-display font-bold text-xl md:text-2xl">
                        <span class="text-[#4285F4]">G</span><span class="text-[#EA4335]">o</span><span
                            class="text-[#FBBC05]">o</span><span class="text-[#4285F4]">g</span><span
                            class="text-[#34A853]">l</span><span class="text-[#EA4335]">e</span>
                    </span>
                </div>

                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span
                        class="text-stone-300 font-sans font-bold text-xs md:text-sm tracking-[0.2em] uppercase">HEALWELL<sup>AI</sup></span>
                </div>

                <div
                    class="w-36 h-36 md:w-44 md:h-44 bg-[#181818] rounded-xl border border-stone-800 flex items-center justify-center p-6 shrink-0 hover:border-stone-600 transition-colors">
                    <span class="text-stone-100 font-display font-semibold text-xl md:text-2xl tracking-wider"><span
                            class="text-indigo-400">N</span>olana</span>
                </div>

            </div>
        </div>
    </div>
</section>
<style>
    @keyframes logo-marquee {
        0% {
            transform: translateX(0%);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .animate-logo-marquee {
        animation: animate-marquee 35s linear infinite;
    }

    .animate-logo-marquee:hover {
        animation-play-state: paused;
    }
</style><?php /**PATH /home/toluwani/Downloads/abog-site-v2/abog-site/resources/views/components/experience.blade.php ENDPATH**/ ?>