<?php
/** @var array{type?: string, message?: string}|null $flash */
/** @var array<int, array<string, mixed>> $myActivities */
/** @var array<int, array<string, mixed>> $communityActivities */
$formatExerciseDate = static function (string $date): string {
    return date('d M Y', strtotime($date));
};

$formatDistance = static function (?string $distance): string {
    return $distance === null ? '—' : number_format((float) $distance, 2) . ' km';
};
?>

<main>
    <?php if (!empty($flash)): ?>
        <div class="container pt-4">
            <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8') ?> mb-0" role="alert">
                <?= htmlspecialchars($flash['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
    <?php endif; ?>
    <section class="share-hero-section py-5" aria-labelledby="sharePageTitle">
        <div class="container py-3 py-lg-4">
            <p class="section-kicker mb-2">Your fitness community</p>
            <h1 class="display-5 fw-bold mb-3" id="sharePageTitle">Share your progress</h1>
            <p class="share-intro mb-0">Choose individual exercise records to share with the FitTrack community.</p>
        </div>
    </section>

    <section class="share-content-section py-5" aria-label="Exercise sharing">
        <div class="container">
            <ul class="nav nav-tabs share-tabs mb-4" id="shareTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="my-activities-tab" data-bs-toggle="tab" data-bs-target="#myActivities" type="button" role="tab" aria-controls="myActivities" aria-selected="true">My Activities</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="community-tab" data-bs-toggle="tab" data-bs-target="#community" type="button" role="tab" aria-controls="community" aria-selected="false">Community</button>
                </li>
            </ul>

            <div class="tab-content" id="shareTabsContent">
                <div class="tab-pane fade show active" id="myActivities" role="tabpanel" aria-labelledby="my-activities-tab" tabindex="0">
                    <?php if ($myActivities === []): ?>
                        <div class="share-empty-state text-center">
                            <i class="bi bi-activity mb-3" aria-hidden="true"></i>
                            <h2 class="h4 fw-bold">No activities yet.</h2>
                            <p class="text-secondary mb-0">Add an exercise from your Dashboard to share it with the community.</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($myActivities as $activity): ?>
                                <div class="col-md-6 col-xl-4">
                                    <article class="share-activity-card h-100">
                                        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                                            <div>
                                                <p class="share-card-label mb-1">Exercise type</p>
                                                <h2 class="h4 fw-bold mb-0"><?= htmlspecialchars($activity['exercise_type'], ENT_QUOTES, 'UTF-8') ?></h2>
                                            </div>
                                            <i class="bi bi-activity share-card-icon" aria-hidden="true"></i>
                                        </div>
                                        <p class="share-card-date mb-4"><?= htmlspecialchars($formatExerciseDate($activity['exercise_date']), ENT_QUOTES, 'UTF-8') ?></p>
                                        <div class="share-metrics mb-4">
                                            <span><i class="bi bi-stopwatch me-1" aria-hidden="true"></i><?= number_format((float) $activity['duration'], 0) ?> mins</span>
                                            <span><i class="bi bi-signpost-2 me-1" aria-hidden="true"></i><?= htmlspecialchars($formatDistance($activity['distance']), ENT_QUOTES, 'UTF-8') ?></span>
                                            <span><i class="bi bi-fire me-1" aria-hidden="true"></i><?= number_format((int) $activity['calories']) ?> kcal</span>
                                        </div>
                                        <?php if ((int) $activity['is_shared'] === 1): ?>
                                            <div class="share-status shared mb-3"><i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Shared</div>
                                <form action="share" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action" value="unshare">
                                                <input type="hidden" name="exercise_id" value="<?= (int) $activity['id'] ?>">
                                                <button class="btn btn-outline-primary w-100" type="submit">Unshare</button>
                                            </form>
                                        <?php else: ?>
                                <form action="share" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action" value="share">
                                                <input type="hidden" name="exercise_id" value="<?= (int) $activity['id'] ?>">
                                                <button class="btn btn-primary w-100" type="submit">Share</button>
                                            </form>
                                        <?php endif; ?>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="community" role="tabpanel" aria-labelledby="community-tab" tabindex="0">
                    <?php if ($communityActivities === []): ?>
                        <div class="share-empty-state text-center">
                            <i class="bi bi-people mb-3" aria-hidden="true"></i>
                            <h2 class="h4 fw-bold">No shared activities yet.</h2>
                            <p class="text-secondary mb-0">Be the first to share your exercise with the community!</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($communityActivities as $activity): ?>
                                <div class="col-md-6 col-xl-4">
                                    <article class="share-activity-card community-card h-100">
                                        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                                            <div>
                                                <p class="share-card-label mb-1">Shared by</p>
                                                <h2 class="h4 fw-bold mb-0"><?= htmlspecialchars($activity['full_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                            </div>
                                            <i class="bi bi-people share-card-icon" aria-hidden="true"></i>
                                        </div>
                                        <p class="share-card-type mb-2"><?= htmlspecialchars($activity['exercise_type'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="share-card-date mb-4"><?= htmlspecialchars($formatExerciseDate($activity['exercise_date']), ENT_QUOTES, 'UTF-8') ?></p>
                                        <div class="share-metrics">
                                            <span><i class="bi bi-stopwatch me-1" aria-hidden="true"></i><?= number_format((float) $activity['duration'], 0) ?> mins</span>
                                            <span><i class="bi bi-signpost-2 me-1" aria-hidden="true"></i><?= htmlspecialchars($formatDistance($activity['distance']), ENT_QUOTES, 'UTF-8') ?></span>
                                            <span><i class="bi bi-fire me-1" aria-hidden="true"></i><?= number_format((int) $activity['calories']) ?> kcal</span>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>
