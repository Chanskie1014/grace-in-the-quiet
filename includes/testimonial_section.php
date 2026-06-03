<?php
declare(strict_types=1);

require_once __DIR__ . '/testimonial_helpers.php';

$testimonialLimit = isset($testimonialLimit) ? (int) $testimonialLimit : 3;
$testimonials = active_testimonials($testimonialLimit);
?>
<section class="border-y border-stone-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">What People Are Saying</p>
            <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950 md:text-4xl">Stories of quiet healing and grace</h2>
        </div>

        <?php if ($testimonials === []): ?>
            <div class="mt-8 rounded-lg border border-stone-200 bg-[#fbf8f3] p-6 text-stone-600 shadow-sm">
                No testimonials available yet.
            </div>
        <?php else: ?>
            <div class="mt-8 grid gap-5 md:grid-cols-<?= e((string) min(3, max(1, count($testimonials)))); ?>">
                <?php foreach ($testimonials as $testimonial): ?>
                    <article class="rounded-lg border border-stone-200 bg-[#fbf8f3] p-6 shadow-sm">
                        <div class="text-sm font-semibold tracking-[0.12em] text-[#9b6f68]" aria-label="Five star rating">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <blockquote class="mt-4 text-base leading-7 text-stone-700">
                            &ldquo;<?= e($testimonial['testimonial']); ?>&rdquo;
                        </blockquote>
                        <div class="mt-6 flex items-center gap-3">
                            <?php if ($testimonial['image']): ?>
                                <img class="h-12 w-12 rounded-full object-cover" src="<?= e(base_url($testimonial['image'])); ?>" alt="">
                            <?php else: ?>
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-800 text-sm font-semibold text-white">
                                    <?= e(strtoupper(substr((string) $testimonial['full_name'], 0, 1))); ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <p class="font-semibold text-stone-950">- <?= e($testimonial['full_name']); ?></p>
                                <?php if ($testimonial['occupation']): ?>
                                    <p class="mt-1 text-sm text-stone-500"><?= e($testimonial['occupation']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
