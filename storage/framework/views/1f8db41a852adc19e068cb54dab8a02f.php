<?php $__env->startSection('title', 'The Collections — ABog Furniture'); ?>
<?php $__env->startSection('meta_description', 'Explore ABog Collections — Architectural furniture, seating, tables, bedrooms, kitchens, offices, and bespoke hospitality spaces crafted to endure.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

    <section id="collections-page" data-header-theme="light"
        class="relative z-40 w-full bg-[#f5f3ef] text-stone-900 pt-28 pb-24 px-6 md:px-16 lg:px-24 overflow-hidden">
        <!-- Subtle architectural grid background -->
        <div
            class="absolute inset-0 pointer-events-none opacity-30 bg-[linear-gradient(to_right,#e5e1da_1px,transparent_1px),linear-gradient(to_bottom,#e5e1da_1px,transparent_1px)] bg-[size:4rem_4rem]">
        </div>

        <div class="max-w-7xl mx-auto relative z-10">

            <!-- 1. EDITORIAL HERO -->
            <div class="mb-16 border-b border-stone-300/80 pb-12">
                <div class="inline-flex items-center gap-3 mb-6">
                    <span class="w-8 h-[2px] bg-[#8c7b6d]"></span>
                    <span class="text-[#8c7b6d] font-sans font-bold text-xs md:text-sm tracking-[0.25em] uppercase">03 The
                        Collections</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                    <div class="lg:col-span-8">
                        <h1
                            class="font-display font-black text-5xl md:text-7xl lg:text-8xl tracking-tight leading-[0.92] text-stone-900">
                            THE COLLECTIONS
                        </h1>
                        <h2
                            class="font-display font-bold text-2xl md:text-4xl leading-tight text-[#8c7b6d] mt-4 tracking-tight">
                            MADE FOR THE WAY YOU LIVE.
                        </h2>
                    </div>
                    <div class="lg:col-span-4">
                        <p class="text-stone-700 text-base md:text-lg font-normal leading-relaxed">
                            A digital showroom and archive of objects made with intention. Guided by our <strong
                                class="text-stone-900 font-semibold">Grid & Grain</strong> philosophy — marrying structural
                            architectural discipline with tactile wood soul.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 2. GALLERY INDEX CATEGORY NAVIGATION -->
            <div class="mb-16">
                <div class="flex items-center justify-between border-b border-stone-300/60 pb-4 mb-8">
                    <span class="text-xs font-mono tracking-widest uppercase text-stone-500">Curated Gallery Index</span>
                    <span id="gallery-count-indicator" class="text-xs font-mono text-[#8c7b6d] font-bold">Showing All <?php echo e($products->count()); ?> <?php echo e(\Illuminate\Support\Str::plural('Work', $products->count())); ?></span>
                </div>

                <nav aria-label="Collections Categories" class="collections-gallery-nav">
                    <div class="flex items-center gap-2 md:gap-3 overflow-x-auto pb-4 hide-scrollbar">
                        <button type="button" data-filter="all"
                            class="cat-filter-btn active px-5 py-2.5 rounded-full text-xs md:text-sm font-sans font-semibold tracking-wider transition-all duration-300 border border-[#8c7b6d] bg-[#8c7b6d] text-white shadow-sm">
                            ALL <span class="ml-1 opacity-75 font-mono text-[10px]">[<?php echo e($products->count()); ?>]</span>
                        </button>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" data-filter="<?php echo e($category->slug); ?>"
                                class="cat-filter-btn px-5 py-2.5 rounded-full text-xs md:text-sm font-sans font-semibold tracking-wider transition-all duration-300 border border-stone-300 bg-white/70 text-stone-700 hover:border-stone-500">
                                <?php echo e(\Illuminate\Support\Str::upper($category->name)); ?> <span class="ml-1 opacity-60 font-mono text-[10px]">[<?php echo e($counts[$category->id] ?? 0); ?>]</span>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </nav>
            </div>

            <!-- 3. ASYMMETRIC EDITORIAL PRODUCT GALLERY GRID -->
            <div id="collections-gallery-grid" class="grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-10 items-start">

                <?php
                    // Full literal class names so Tailwind can see them at build time.
                    $spanClass = [12 => 'md:col-span-12', 8 => 'md:col-span-8', 6 => 'md:col-span-6', 4 => 'md:col-span-4'];
                    $ratioClass = [12 => 'aspect-[21/9]', 8 => 'aspect-[16/10]', 6 => 'aspect-[4/3]', 4 => 'aspect-[4/5]'];
                ?>

                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $span = $spans[$loop->index] ?? 6;
                        $cover = $product->cover_url ?? asset('assets/og-default.jpg');
                        $href = route('collections.product', [$product->category->slug, $product->slug]);
                    ?>
                    <article class="product-gallery-card <?php echo e($spanClass[$span] ?? 'md:col-span-6'); ?> group bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500"
                        data-category="<?php echo e($product->category->slug); ?>">
                        <a href="<?php echo e($href); ?>" class="relative block overflow-hidden <?php echo e($ratioClass[$span] ?? 'aspect-[4/3]'); ?> bg-stone-200" aria-label="View <?php echo e($product->name); ?>">
                            <?php if($product->cover_url): ?>
                                <img src="<?php echo e($cover); ?>" alt="<?php echo e($product->name); ?>" width="1200" height="800"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                    <?php if($loop->index < 2): ?> fetchpriority="high" <?php else: ?> loading="lazy" decoding="async" <?php endif; ?> />
                            <?php else: ?>
                                <div class="flex h-full w-full items-center justify-center text-sm text-stone-400">Image coming soon</div>
                            <?php endif; ?>
                            <div class="absolute top-4 left-4 bg-stone-950/80 backdrop-blur-md text-white text-[11px] font-mono px-3 py-1 rounded-full uppercase tracking-wider"><?php echo e($product->category->name); ?></div>
                        </a>
                        <div class="p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-mono text-[#8c7b6d] uppercase tracking-widest block mb-1">Collection N&deg; <?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?></span>
                                <h3 class="font-display font-bold text-2xl md:text-3xl text-stone-900"><a href="<?php echo e($href); ?>" class="hover:text-[#8c7b6d] transition-colors"><?php echo e($product->name); ?></a></h3>
                            </div>
                            <button type="button" data-product-title="<?php echo e($product->name); ?>"
                                data-product-category="<?php echo e($product->category->name); ?>"
                                data-product-img="<?php echo e($cover); ?>"
                                class="open-quote-modal inline-flex items-center justify-center px-6 py-3 bg-stone-900 hover:bg-[#8c7b6d] text-white font-sans text-xs font-semibold rounded-full tracking-wider uppercase transition-all duration-300 shadow-md">
                                <span>Request Quote</span>
                                <span class="ml-2 font-light text-base">&rsaquo;</span>
                            </button>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="md:col-span-12 rounded-3xl border border-dashed border-stone-300 bg-white/70 p-12 text-center">
                        <p class="font-display text-2xl font-bold">The collection is being updated.</p>
                        <p class="mt-2 text-stone-600">Tell us what you have in mind and we will make it for you.</p>
                        <button type="button" data-product-title="General enquiry" data-product-category="Custom project"
                            class="open-quote-modal mt-6 inline-flex rounded-full bg-[#8c7b6d] px-7 py-3 text-sm font-semibold text-white hover:bg-[#7a6a5c]">Request a custom quote</button>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/toluwani/Downloads/abog-site-v2/abog-site/resources/views/collections/index.blade.php ENDPATH**/ ?>