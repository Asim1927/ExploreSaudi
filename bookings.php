<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/tours-data.php';
startAuthSession();

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    authRedirect('login.php');
}

$pageTitle = 'My Bookings';
$notice = $_SESSION['booking_notice'] ?? '';
unset($_SESSION['booking_notice']);
$error = '';
$bookings = [];

try {
    $pdo = connectDatabase();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!validAuthToken()) {
            http_response_code(403);
            $error = 'Your form has expired. Please try again.';
        } elseif (!$bookingId || !cancelUserBooking($pdo, $bookingId, $userId)) {
            $error = 'This booking could not be cancelled.';
        } else {
            $_SESSION['booking_notice'] = 'Booking cancelled.';
            authRedirect('bookings.php');
        }
    }
    $bookings = bookingsForUser($pdo, $userId);
} catch (PDOException $exception) {
    error_log('Explore Saudi bookings database error: ' . $exception->getCode());
    http_response_code(503);
    $error = 'Bookings are temporarily unavailable. Please try again later.';
}

require __DIR__ . '/includes/tour-header.php';
?>
<main id="main" class="container tour-page">
    <h1>My Bookings</h1>
    <?php if ($notice !== ''): ?>
        <p class="booking-notice" role="status"><?= authEscape($notice) ?></p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p class="tour-error" role="alert"><?= authEscape($error) ?></p>
    <?php endif; ?>
    <?php if (!$bookings && $error === ''): ?>
        <p>You have no bookings yet. <a href="tours.php">Explore Tours</a>.</p>
    <?php elseif ($bookings): ?>
        <div class="cards">
            <?php foreach ($bookings as $booking): ?>
                <article class="card card-body tour-panel">
                    <h2><a href="tour.php?id=<?= (int) $booking['tour_id'] ?>"><?= authEscape($booking['title']) ?></a></h2>
                    <p><?= authEscape($booking['destination']) ?> &middot; <?= authEscape(displayDeparture($booking['starts_at'])) ?></p>
                    <p>Guests: <?= (int) $booking['guest_count'] ?> &middot; <?= authEscape(ucfirst($booking['status'])) ?></p>
                    <?php if ($booking['status'] === 'confirmed' && $booking['starts_at'] > saudiNow()): ?>
                        <form method="post" data-cancel-booking>
                            <input type="hidden" name="csrf_token" value="<?= authEscape(authToken()) ?>">
                            <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                            <button type="submit" class="btn tour-button">Cancel Booking</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<script src="<?= versionedAsset('booking.js') ?>" defer></script>
</body>
</html>
