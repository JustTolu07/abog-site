<?php
    $pageTitle = trim($__env->yieldContent('title')) ?: 'ABog Furniture — Crafted to Endure';
    $pageDesc  = trim($__env->yieldContent('meta_description')) ?: 'Bespoke furniture, interiors and joinery made in Nigeria since 1990. Request a quote from ABog for homes, offices, hotels and institutions.';
    $pageImage = trim($__env->yieldContent('og_image')) ?: asset('assets/og-default.jpg');
    $canonical = url()->current();
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FurnitureStore',
        'name' => config('site.name'),
        'alternateName' => 'ABog',
        'url' => url('/'),
        'image' => asset('assets/og-default.jpg'),
        'description' => 'Bespoke furniture, interiors and joinery manufacturer in Nigeria.',
        'foundingDate' => (string) config('site.founded'),
        'telephone' => config('site.phone'),
        'email' => config('site.email'),
        'areaServed' => 'NG',
        'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'NG'],
    ];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#0c0a09">

    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="<?php echo e($pageDesc); ?>">
    <meta name="robots" content="<?php echo $__env->yieldContent('robots', 'index, follow, max-image-preview:large'); ?>">
    <link rel="canonical" href="<?php echo e($canonical); ?>">
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>" sizes="any">

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="<?php echo $__env->yieldContent('og_type', 'website'); ?>">
    <meta property="og:site_name" content="ABog Furniture">
    <meta property="og:locale" content="en_NG">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDesc); ?>">
    <meta property="og:url" content="<?php echo e($canonical); ?>">
    <meta property="og:image" content="<?php echo e($pageImage); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo e($pageDesc); ?>">
    <meta name="twitter:image" content="<?php echo e($pageImage); ?>">

    <!-- Fonts: only the weights the design uses -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800;900&family=Geist:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
    <?php echo $__env->yieldPushContent('head'); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased bg-stone-950 text-stone-100 selection:bg-stone-500 selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2 focus:bg-stone-800 focus:text-white focus:outline-none focus:ring-2 focus:ring-stone-500 rounded-md">
        Skip to main content
    </a>

    <?php echo $__env->yieldContent('navbar'); ?>

    <main id="main-content" tabindex="-1" class="outline-none">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php if (isset($component)) { $__componentOriginalf74a3d62bfe035c9561607e901da4f8a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf74a3d62bfe035c9561607e901da4f8a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.quote-modal','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('quote-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf74a3d62bfe035c9561607e901da4f8a)): ?>
<?php $attributes = $__attributesOriginalf74a3d62bfe035c9561607e901da4f8a; ?>
<?php unset($__attributesOriginalf74a3d62bfe035c9561607e901da4f8a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf74a3d62bfe035c9561607e901da4f8a)): ?>
<?php $component = $__componentOriginalf74a3d62bfe035c9561607e901da4f8a; ?>
<?php unset($__componentOriginalf74a3d62bfe035c9561607e901da4f8a); ?>
<?php endif; ?>

    <!-- Floating WhatsApp shortcut: lowest-friction way to reach the team -->
    <a id="whatsapp-fab"
       href="https://wa.me/<?php echo e(config('site.whatsapp')); ?>?text=<?php echo e(rawurlencode('Hello ABog, I would like to enquire about your furniture.')); ?>"
       target="_blank" rel="noopener"
       class="fixed bottom-5 right-5 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-xl shadow-black/30 transition-transform hover:scale-105 focus-visible:outline-white"
       aria-label="Chat with ABog on WhatsApp">
        <svg viewBox="0 0 32 32" class="h-7 w-7 fill-current" aria-hidden="true"><path d="M16.04 3C9.4 3 4 8.38 4 15.02c0 2.12.55 4.19 1.6 6.01L4 29l8.14-1.56a12.03 12.03 0 0 0 3.9.65C22.68 28.1 28 22.72 28 16.08 28 9.44 22.68 3 16.04 3Zm0 22.1c-1.2 0-2.38-.3-3.42-.87l-.5-.27-4.83.93.96-4.7-.3-.5a9.06 9.06 0 0 1-1.4-4.8c0-5 4.1-9.05 9.12-9.05 5.03 0 9.1 4.05 9.1 9.05s-4.07 9.2-9.1 9.2Zm5-6.8c-.27-.14-1.62-.8-1.87-.9-.25-.09-.43-.14-.62.14-.18.27-.7.9-.86 1.08-.16.18-.32.2-.6.07-.27-.14-1.15-.42-2.2-1.35-.8-.72-1.35-1.6-1.5-1.87-.16-.27-.02-.42.12-.55.12-.12.27-.32.4-.48.14-.16.18-.27.27-.46.1-.18.05-.34-.02-.48-.07-.14-.62-1.5-.85-2.05-.22-.54-.45-.46-.62-.47h-.53c-.18 0-.48.07-.73.34-.25.27-.96.94-.96 2.3 0 1.35.98 2.66 1.12 2.84.14.18 1.94 2.96 4.7 4.15.66.28 1.17.45 1.57.58.66.2 1.26.17 1.73.1.53-.08 1.62-.66 1.85-1.3.23-.64.23-1.18.16-1.3-.07-.11-.25-.18-.52-.32Z"/></svg>
    </a>
</body>
</html>
<?php /**PATH /home/toluwani/Downloads/abog-site-v2/abog-site/resources/views/layouts/app.blade.php ENDPATH**/ ?>