<!-- REQUEST A QUOTE: one modal shared by every page. Buttons with .open-quote-modal open it (see js/animations/quote.js) -->
<div id="quote-modal" role="dialog" aria-modal="true" aria-labelledby="modal-product-title" aria-hidden="true"
    class="fixed inset-0 z-[70] flex items-end justify-center bg-stone-950/80 p-0 opacity-0 backdrop-blur-md transition-opacity duration-300 pointer-events-none sm:items-center sm:p-4">
    <div data-lenis-prevent
        class="relative max-h-[94dvh] w-full max-w-xl overflow-y-auto rounded-t-3xl border border-stone-200 bg-white text-stone-900 shadow-2xl sm:rounded-3xl">

        <button type="button" id="close-quote-modal" aria-label="Close dialog"
            class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-stone-100 text-2xl leading-none text-stone-600 transition-colors hover:bg-stone-200">&times;</button>

        <div class="p-6 sm:p-8">
            <div class="mb-6 flex items-center gap-4 border-b border-stone-200 pb-6 pr-10">
                <img id="modal-product-img" src="" alt="" width="64" height="64" class="hidden h-16 w-16 rounded-xl border border-stone-200 object-cover">
                <div class="min-w-0">
                    <span class="font-mono text-xs uppercase tracking-wider text-[#8c7b6d]">Free quote &middot; No obligation</span>
                    <h2 id="modal-product-title" class="font-display text-xl font-bold text-stone-900">Request a quote</h2>
                    <p id="modal-product-category" class="font-mono text-xs text-stone-500"></p>
                </div>
            </div>

            <form id="quote-modal-form" action="<?php echo e(route('quotes.store')); ?>" method="POST" class="space-y-4" novalidate>
                <?php echo csrf_field(); ?>
                <input type="hidden" name="product_name" id="quote-product-name" value="">
                <!-- Honeypot (hidden from people, tempting to bots) -->
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div id="quote-error" role="alert" aria-live="assertive" class="hidden rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700"></div>

                <div>
                    <label for="quote-name" class="mb-1 block font-mono text-xs uppercase tracking-wider text-stone-600">Your name <span class="text-red-600" aria-hidden="true">*</span></label>
                    <input id="quote-name" name="name" type="text" required autocomplete="name" placeholder="e.g. Adaeze Okafor"
                        class="w-full rounded-xl border border-stone-300 px-4 py-3 font-sans text-base focus:border-[#8c7b6d] focus:outline-none sm:text-sm">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="quote-phone" class="mb-1 block font-mono text-xs uppercase tracking-wider text-stone-600">Phone / WhatsApp</label>
                        <input id="quote-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="0803 000 0000"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 font-sans text-base focus:border-[#8c7b6d] focus:outline-none sm:text-sm">
                    </div>
                    <div>
                        <label for="quote-email" class="mb-1 block font-mono text-xs uppercase tracking-wider text-stone-600">Email</label>
                        <input id="quote-email" name="email" type="email" inputmode="email" autocomplete="email" placeholder="you@example.com"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 font-sans text-base focus:border-[#8c7b6d] focus:outline-none sm:text-sm">
                    </div>
                </div>
                <p class="-mt-2 text-xs text-stone-500">Phone <em>or</em> email &mdash; whichever you prefer.</p>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="quote-project" class="mb-1 block font-mono text-xs uppercase tracking-wider text-stone-600">Project type</label>
                        <select id="quote-project" name="project_type"
                            class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 font-sans text-base focus:border-[#8c7b6d] focus:outline-none sm:text-sm">
                            <option value="">Select (optional)</option>
                            <option>Home / residential</option>
                            <option>Office / workplace</option>
                            <option>Hotel / restaurant / hospitality</option>
                            <option>School / institution</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div id="quote-material-wrap">
                        <label for="quote-material" class="mb-1 block font-mono text-xs uppercase tracking-wider text-stone-600">Preferred finish</label>
                        <select id="quote-material" name="material"
                            class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 font-sans text-base focus:border-[#8c7b6d] focus:outline-none sm:text-sm">
                            <option value="">Not sure yet</option>
                            <option>Natural African Teak (Solid)</option>
                            <option>Ebonized Hardwood</option>
                            <option>Brushed Solid Brass Accents</option>
                            <option>Tactile Bouclé Fabric Upholstery</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="quote-message" class="mb-1 block font-mono text-xs uppercase tracking-wider text-stone-600">Project notes / dimensions</label>
                    <textarea id="quote-message" name="message" rows="3" placeholder="Tell us about your space, quantities or custom sizes…"
                        class="w-full rounded-xl border border-stone-300 px-4 py-3 font-sans text-base focus:border-[#8c7b6d] focus:outline-none sm:text-sm"></textarea>
                </div>

                <button type="submit" id="quote-submit"
                    class="w-full rounded-full bg-[#8c7b6d] py-4 font-sans text-sm font-semibold uppercase tracking-wider text-white shadow-md transition-colors hover:bg-[#7a6a5c] disabled:opacity-60">
                    Send my quote request
                </button>

                <p class="text-center text-xs text-stone-500">We reply within 24 hours. Your details are only used to prepare your quote.</p>
                <p class="text-center text-sm text-stone-600">
                    Prefer to chat?
                    <a id="quote-whatsapp" href="https://wa.me/<?php echo e(config('site.whatsapp')); ?>" target="_blank" rel="noopener" class="font-semibold text-[#8c7b6d] underline underline-offset-2">WhatsApp us</a>
                    or call <a href="tel:<?php echo e(config('site.phone')); ?>" class="font-semibold text-stone-900"><?php echo e(config('site.phone_display')); ?></a>
                </p>
            </form>

            <div id="quote-success-notice" class="hidden p-6 text-center" role="status" aria-live="polite" tabindex="-1">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-xl font-bold text-emerald-700" aria-hidden="true">&check;</div>
                <h3 class="font-display text-lg font-bold text-stone-900">Request received</h3>
                <p class="mt-1 text-sm text-stone-600">Thank you. Our team will contact you within 24 hours with your quote.</p>
                <button type="button" data-close-quote class="mt-6 rounded-full bg-stone-900 px-6 py-3 text-xs font-semibold uppercase tracking-wider text-white hover:bg-stone-800">Close</button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/toluwani/Downloads/abog-site-v2/abog-site/resources/views/components/quote-modal.blade.php ENDPATH**/ ?>