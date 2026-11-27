<footer id="footer-section"
    class="relative z-40 flex min-h-[85svh] w-full flex-col justify-between overflow-hidden bg-stone-950 text-stone-100 md:min-h-screen">

    <!-- Background image with overlay -->
    <div class="absolute inset-0 z-0">
        <img src="<?php echo e(asset('assets/foot.webp')); ?>" alt="" loading="lazy" decoding="async"
            class="h-full w-full scale-105 object-cover object-center brightness-[.4] contrast-125 filter">
        <div class="absolute inset-0 bg-gradient-to-b from-stone-950/90 via-stone-950/70 to-stone-950/95 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-12 px-6 pb-12 pt-20 md:flex-row md:px-16">
        <!-- Navigation -->
        <nav aria-label="Footer navigation" class="space-y-6">
            <span class="block text-xs font-semibold uppercase tracking-[0.25em] text-[#8c7b6d]">Navigation</span>
            <ul class="space-y-1 text-sm font-medium md:text-base">
                <li><a href="<?php echo e(route('home')); ?>" class="inline-block py-1.5 text-stone-300 transition-colors hover:text-white">Home</a></li>
                <li><a href="<?php echo e(route('about')); ?>" class="inline-block py-1.5 text-stone-400 transition-colors hover:text-white">About us</a></li>
                <li><a href="<?php echo e(route('process')); ?>" class="inline-block py-1.5 text-stone-400 transition-colors hover:text-white">Processes</a></li>
                <li><a href="<?php echo e(route('collections')); ?>" class="inline-block py-1.5 text-stone-400 transition-colors hover:text-white">Collections</a></li>
                <li><a href="<?php echo e(route('projects')); ?>" class="inline-block py-1.5 text-stone-400 transition-colors hover:text-white">Projects</a></li>
            </ul>
        </nav>

        <!-- Contact: every line is tappable -->
        <address class="space-y-6 not-italic">
            <span class="block text-xs font-semibold uppercase tracking-[0.25em] text-[#8c7b6d]">Studio</span>
            <div class="space-y-1 text-sm text-stone-400 md:text-base">
                <p class="py-1.5"><?php echo e(config('site.locations')); ?></p>
                <p><a href="mailto:<?php echo e(config('site.email')); ?>" class="inline-block break-all py-1.5 text-stone-200 transition-colors hover:text-white"><?php echo e(config('site.email')); ?></a></p>
                <p><a href="tel:<?php echo e(config('site.phone')); ?>" class="inline-block py-1.5 text-stone-200 transition-colors hover:text-white"><?php echo e(config('site.phone_display')); ?></a></p>
                <p><a href="https://wa.me/<?php echo e(config('site.whatsapp')); ?>" target="_blank" rel="noopener" class="inline-block py-1.5 text-stone-200 transition-colors hover:text-white">Chat on WhatsApp &rarr;</a></p>
            </div>
        </address>

        <!-- Pitch + primary CTA -->
        <div class="max-w-md space-y-6 md:text-right">
            <p class="text-xs leading-relaxed tracking-wide text-stone-300 md:text-sm">
                ABog Multitechnology designs and manufactures furniture, interiors and complete spatial solutions,
                crafting enduring spaces and bespoke pieces for over thirty-six years.
            </p>
            <div class="flex pt-2 md:justify-end">
                <button type="button" data-product-title="General enquiry" data-product-category="Project consultation"
                    class="open-quote-modal group inline-flex items-center rounded-full bg-stone-100 py-3 pl-6 pr-3 text-xs font-semibold uppercase tracking-wider text-stone-900 shadow-2xl transition-all duration-300 hover:bg-white md:text-sm">
                    <span>Start your project</span>
                    <span class="ml-4 flex h-7 w-7 items-center justify-center rounded-full bg-stone-900 text-white transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Decorative wordmark (not a heading, so each page keeps a single h1) -->
    <div class="relative z-10 flex w-full items-end justify-center overflow-hidden px-4 pb-4 pt-12 sm:px-6 md:px-12" aria-hidden="true">
        <p class="pointer-events-none translate-y-3 font-display text-[22vw] font-black uppercase leading-none tracking-tighter text-stone-100/90 drop-shadow-2xl sm:text-[24vw] md:text-[25vw]">
            ABOG<span class="ml-[-2vw] inline-block align-top text-[10vw] leading-none text-[#8c7b6d]">*</span>
        </p>
    </div>

    <div class="relative z-10 flex w-full flex-col items-center justify-between gap-2 border-t border-stone-800/80 bg-stone-950/80 px-6 py-4 text-[10px] uppercase tracking-widest text-stone-500 backdrop-blur-md sm:flex-row md:px-16 md:text-xs">
        <span>&copy; <?php echo e(date('Y')); ?> ABOG MULTITECHNOLOGY. ALL RIGHTS RESERVED.</span>
        <span>WEB DESIGNED BY AUTHENTECH</span>
    </div>
</footer>
<?php /**PATH /home/toluwani/Downloads/abog-site-v2/abog-site/resources/views/components/footer.blade.php ENDPATH**/ ?>