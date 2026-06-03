<?php
declare(strict_types=1);

$pageTitle = 'About';
$currentPage = 'about';

$journeyItems = [
    [
        'step' => '01',
        'title' => 'Pain',
        'description' => 'Broken relationships, abandonment, and emotional struggles became places where God began revealing the need for deeper healing.',
    ],
    [
        'step' => '02',
        'title' => 'Healing',
        'description' => 'God\'s Word, prayer, counseling, and honest reflection became steady paths toward restoration and grace.',
    ],
    [
        'step' => '03',
        'title' => 'Renewal',
        'description' => 'Christian CBT helped connect biblical truth with renewed thinking, emotional awareness, and practical daily growth.',
    ],
    [
        'step' => '04',
        'title' => 'Purpose',
        'description' => 'Her calling now is to help others experience Christ-centered healing and walk confidently in their identity in Him.',
    ],
];

$credentials = [
    ['title' => 'Bachelor of Secondary Education - English', 'type' => 'Education'],
    ['title' => 'Osaka Japanese Language School', 'type' => 'Education'],
    ['title' => 'Master\'s in Christian Counseling', 'type' => 'Ongoing'],
    ['title' => 'Philippine Association of Christian Counselors', 'type' => 'Association'],
    ['title' => 'Asia Christian Counselors Association', 'type' => 'Association'],
    ['title' => 'Christian CBT Coach', 'type' => 'Certification'],
    ['title' => 'Discipler Life Coach', 'type' => 'Certification'],
];

$goals = [
    ['title' => 'Provide Christ-Centered Healing', 'description' => 'Guide individuals in processing pain, emotions, and life struggles through God\'s comfort.'],
    ['title' => 'Renew the Mind Through God\'s Truth', 'description' => 'Help individuals recognize and transform unhealthy thought patterns using Christian CBT principles grounded in Scripture.'],
    ['title' => 'Create a Safe and Grace-Filled Space', 'description' => 'Offer a supportive environment where people feel seen, heard, and accepted without judgment.'],
    ['title' => 'Equip Others to Comfort Others', 'description' => 'Encourage individuals to not only receive healing but also become vessels of God\'s comfort to others.'],
    ['title' => 'Integrate Faith and Practical Tools', 'description' => 'Provide both biblical encouragement and practical strategies for lasting growth and renewal.'],
];

function about_credential_icon(string $type): string
{
    if ($type === 'Education' || $type === 'Ongoing') {
        return '<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 8.5 12 4l9 4.5-9 4.5L3 8.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M7 11v4.5c0 1.3 2.2 2.5 5 2.5s5-1.2 5-2.5V11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M20 9v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>';
    }

    return '<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 15.5a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Z" stroke="currentColor" stroke-width="1.7"/><path d="m9 14.7-1.2 5.1 4.2-2.2 4.2 2.2-1.2-5.1" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m10.3 11.5 1.1 1.1 2.4-2.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

function about_goal_icon(): string
{
    return '<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 20V9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M12 13c-3.6 0-6.2-2.3-6.2-5.4V5.8h1.8c3.1 0 5.4 2.6 5.4 6.2v1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 16c3.6 0 6.2-2.3 6.2-5.4V8.8h-1.8c-3.1 0-5.4 2.6-5.4 6.2v1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>';
}

require_once __DIR__ . '/includes/coach.php';

$coach = getCoachProfile();
$coachName = (string) ($coach['full_name'] ?? DEFAULT_COACH_FULL_NAME);
$coachHeadline = (string) ($coach['headline'] ?? DEFAULT_COACH_HEADLINE);
$coachBio = (string) ($coach['short_bio'] ?? DEFAULT_COACH_SHORT_BIO);
$coachImage = $coach['image'] ?? null;
$coachHeadlineParts = coach_headline_parts($coachHeadline);
$metaDescription = 'Meet Coach ' . $coachName . ', ' . $coachHeadline . '. ' . $coachBio;

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main class="bg-[#FAF7F2] text-[#3F3F46]">
    <section class="border-b border-[#eadfd7] bg-[#FAF7F2]">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 md:grid-cols-[0.95fr_1.05fr] md:items-center md:py-16 lg:py-20">
            <div class="relative">
                <div class="relative overflow-hidden rounded-lg border border-[#e4d8cf] bg-white shadow-sm">
                    <div class="aspect-[4/5] bg-gradient-to-br from-[#f4e6dc] via-white to-[#dfe8da]">
                        <?php if ($coachImage): ?>
                            <img class="h-full w-full object-cover" src="<?= e(base_url($coachImage)); ?>" alt="<?= e($coachName); ?>">
                        <?php else: ?>
                            <div class="flex h-full flex-col items-center justify-center px-8 text-center">
                                <div class="flex h-32 w-32 items-center justify-center rounded-full border border-white/80 bg-white/70 text-4xl font-semibold text-[#8e6b5f] shadow-sm">
                                    <?= e(strtoupper(substr($coachName, 0, 2))); ?>
                                </div>
                                <p class="mt-6 text-sm font-semibold uppercase tracking-[0.18em] text-[#6f7f67]">Coach Profile</p>
                                <p class="mt-3 max-w-xs text-base leading-7 text-[#3F3F46]">
                                    <?= e($coachBio); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#6f7f67]">Meet Your Coach</p>
                <h1 class="mt-4 text-4xl font-semibold leading-tight text-[#2f2f36] md:text-5xl"><?= e($coachName); ?></h1>
                <div class="mt-5 flex flex-wrap gap-2">
                    <?php foreach ($coachHeadlineParts as $index => $headlinePart): ?>
                        <span class="rounded-full border <?= e($index % 2 === 0 ? 'border-[#A8BBA2]/70 text-[#63745f]' : 'border-[#D8B4A0]/70 text-[#8e6b5f]'); ?> bg-white px-3 py-1 text-sm font-semibold"><?= e($headlinePart); ?></span>
                    <?php endforeach; ?>
                </div>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-[#56565f]">
                    <?= e($coachBio); ?>
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a class="inline-flex justify-center rounded-md bg-[#6f7f67] px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#5f7059]" href="<?= e(base_url('booking.php')); ?>">
                        Book a Session
                    </a>
                    <a class="inline-flex justify-center rounded-md border border-[#d8cbc2] bg-white px-5 py-3 text-sm font-semibold text-[#3F3F46] hover:bg-[#f7efe9]" href="#journey">
                        Read My Story
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="journey" class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#8e6b5f]">Personal Healing Journey Timeline</p>
                <h2 class="mt-3 text-3xl font-semibold leading-tight text-[#2f2f36] md:text-4xl">My Journey</h2>
                <p class="mt-4 text-base leading-7 text-[#56565f]">
                    Her story is held with honesty and hope: pain met by grace, healing shaped by Scripture, and purpose formed through renewal.
                </p>
            </div>

            <div class="mt-9 grid gap-5 md:grid-cols-4">
                <?php foreach ($journeyItems as $index => $item): ?>
                    <article class="relative rounded-lg border border-[#eadfd7] bg-[#FAF7F2] p-6 shadow-sm">
                        <?php if ($index < count($journeyItems) - 1): ?>
                            <div class="absolute -right-3 top-1/2 hidden h-px w-6 bg-[#D8B4A0] md:block"></div>
                        <?php endif; ?>
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#A8BBA2] text-sm font-semibold text-white">
                            <?= e($item['step']); ?>
                        </div>
                        <h3 class="mt-5 text-xl font-semibold text-[#2f2f36]"><?= e($item['title']); ?></h3>
                        <p class="mt-3 text-sm leading-6 text-[#56565f]"><?= e($item['description']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="border-y border-[#eadfd7] bg-[#FAF7F2]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#6f7f67]">Education &amp; Certifications</p>
                    <h2 class="mt-3 text-3xl font-semibold leading-tight text-[#2f2f36] md:text-4xl">Professional preparation with spiritual care</h2>
                </div>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($credentials as $credential): ?>
                    <article class="rounded-lg border border-[#eadfd7] bg-white p-5 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-[#f2e2d8] text-sm font-semibold text-[#8e6b5f]">
                                <?= about_credential_icon($credential['type']); ?>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#6f7f67]"><?= e($credential['type']); ?></p>
                                <h3 class="mt-2 text-base font-semibold leading-6 text-[#2f2f36]"><?= e($credential['title']); ?></h3>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="grid gap-6 md:grid-cols-2">
                <article class="rounded-lg border border-[#eadfd7] bg-[#FAF7F2] p-6 shadow-sm md:p-8">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#8e6b5f]">Vision</p>
                    <h2 class="mt-3 text-2xl font-semibold leading-8 text-[#2f2f36]">A Christ-centered community where hearts are healed, minds are renewed, and lives are restored.</h2>
                    <p class="mt-4 text-sm leading-7 text-[#56565f]">
                        As people receive God&apos;s comfort, they are strengthened to extend that same comfort to others.
                    </p>
                </article>

                <article class="rounded-lg border border-[#d9e2d4] bg-[#eef4ea] p-6 shadow-sm md:p-8">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#6f7f67]">Mission</p>
                    <h2 class="mt-3 text-2xl font-semibold leading-8 text-[#2f2f36]">To create a safe and grace-filled space.</h2>
                    <p class="mt-4 text-sm leading-7 text-[#56565f]">
                        Where individuals can experience God&apos;s healing, renew their minds through His truth, and grow in their identity in Christ so the comfort they receive from God will overflow into the lives of others.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="border-y border-[#eadfd7] bg-[#FAF7F2]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#8e6b5f]">Community Goals</p>
                <h2 class="mt-3 text-3xl font-semibold leading-tight text-[#2f2f36] md:text-4xl">Core Goals</h2>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
                <?php foreach ($goals as $goal): ?>
                    <article class="rounded-lg border border-[#eadfd7] bg-white p-5 shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-md bg-[#eef4ea] text-[#6f7f67]">
                            <?= about_goal_icon(); ?>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold leading-7 text-[#2f2f36]"><?= e($goal['title']); ?></h3>
                        <p class="mt-3 text-sm leading-6 text-[#56565f]"><?= e($goal['description']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bg-[#efe4da]">
        <div class="mx-auto max-w-5xl px-4 py-14 text-center md:py-20">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[#8e6b5f]">Foundation Verse</p>
            <h2 class="mt-4 text-3xl font-semibold leading-tight text-[#2f2f36] md:text-5xl">2 Corinthians 1:3&ndash;4</h2>
            <p class="mx-auto mt-6 max-w-3xl text-xl leading-9 text-[#4d4d55]">
                Blessed be the God and Father of our Lord Jesus Christ, the Father of mercies and God of all comfort, who comforts us in all our affliction, so that we may be able to comfort those who are in any affliction, with the comfort with which we ourselves are comforted by God.
            </p>
            <p class="mt-5 text-sm font-semibold uppercase tracking-[0.18em] text-[#8e6b5f]">NASB</p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-4xl px-4 py-12 text-center md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#6f7f67]">You Are Welcome Here</p>
            <h2 class="mt-4 text-3xl font-semibold leading-tight text-[#2f2f36] md:text-4xl">If you are feeling tired, overwhelmed, or quietly carrying pain, you are not alone.</h2>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-[#56565f]">
                <?= e($siteName); ?> is a safe place to begin again with honesty, prayer, practical tools, and Christ-centered care.
            </p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a class="inline-flex justify-center rounded-md bg-[#6f7f67] px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#5f7059]" href="<?= e(base_url('booking.php')); ?>">
                    Book a Session
                </a>
                <a class="inline-flex justify-center rounded-md border border-[#d8cbc2] bg-white px-5 py-3 text-sm font-semibold text-[#3F3F46] hover:bg-[#f7efe9]" href="<?= e(base_url('contact.php')); ?>">
                    Send a Message
                </a>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
