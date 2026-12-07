<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/tours-data.php';
startAuthSession();

$pageTitle = 'Explore Tours';
$error = '';
$tours = [];
try {
    $tours = upcomingTours(connectDatabase());
} catch (PDOException $exception) {
    error_log('Explore Saudi tour listing database error: ' . $exception->getCode());
    http_response_code(503);
    $error = 'Tours are temporarily unavailable. Please try again later.';
}

require __DIR__ . '/includes/tour-header.php';
?>
<main id="main" class="container tour-page">
    <h1>Explore Tours</h1>
    <?php if ($error !== ''): ?>
        <p role="alert"><?= authEscape($error) ?></p>
    <?php elseif (!$tours): ?>
        <p>No upcoming tours are listed yet.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($tours as $tour): ?>
                <article class="card card-body tour-panel">
                    <h2><?= authEscape($tour['title']) ?></h2>
                    <p><?= authEscape($tour['destination']) ?></p>
                    <p><?= authEscape(displayDeparture($tour['starts_at'])) ?> (Saudi time)</p>
                    <p>SAR <?= authEscape($tour['price_sar']) ?> per guest</p>
                    <div><a class="btn" href="tour.php?id=<?= (int) $tour['id'] ?>">View Details</a></div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
