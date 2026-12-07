<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/tours-data.php';
startAuthSession();

$tourId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$userId = $_SESSION['user_id'] ?? null;
$tour = false;
$error = '';
$guestValue = '1';
$formKey = '';

if (!$tourId) {
    http_response_code(404);
    $error = 'Tour not found.';
} else {
    try {
        $pdo = connectDatabase();
        $tour = findTour($pdo, $tourId);

        if (!$tour) {
            http_response_code(404);
            $error = 'Tour not found.';
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$userId) {
                authRedirect('login.php?tour=' . $tourId);
            }

            $guestValue = authInput('guest_count');
            $guests = filter_var($guestValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
            $postedKey = authInput('booking_request');
            $request = $_SESSION['booking_requests'][$postedKey] ?? null;
            if (!validAuthToken()) {
                http_response_code(403);
                $error = 'Your form has expired. Please try again.';
            } elseif (!$request || $request['tour_id'] !== $tourId) {
                http_response_code(409);
                $error = 'Please use the current booking form to try again.';
            } elseif ($request['confirmed']) {
                $_SESSION['booking_notice'] = 'Booking confirmed. You can review it below.';
                authRedirect('bookings.php');
            } elseif ($guests === false) {
                $formKey = $postedKey;
                $error = 'Enter a valid whole number of guests.';
            } else {
                $formKey = $postedKey;
                $bookingError = bookTour($pdo, $tourId, $userId, $guests);
                if ($bookingError === null) {
                    // Keep the session locked until the completed request is recorded.
                    $_SESSION['booking_requests'][$postedKey]['confirmed'] = true;
                    $_SESSION['booking_notice'] = 'Booking confirmed. You can review it below.';
                    authRedirect('bookings.php');
                }
                $error = $bookingError;
                $tour = findTour($pdo, $tourId);
            }
        }
    } catch (PDOException $exception) {
        error_log('Explore Saudi booking database error: ' . $exception->getCode());
        http_response_code(503);
        $error = 'Tour booking is temporarily unavailable. Please try again later.';
    }
}

$pageTitle = $tour ? $tour['title'] : 'Tour Details';
if ($userId && $tour && $tour['starts_at'] > saudiNow() && (int) $tour['available'] > 0 && $formKey === '') {
    $formKey = bin2hex(random_bytes(24));
    $_SESSION['booking_requests'][$formKey] = ['tour_id' => $tourId, 'confirmed' => false];
    $_SESSION['booking_requests'] = array_slice($_SESSION['booking_requests'], -40, null, true);
}
require __DIR__ . '/includes/tour-header.php';
?>
<main id="main" class="container tour-page">
    <p><a href="tours.php">Back to Explore Tours</a></p>
    <h1><?= authEscape($pageTitle) ?></h1>
    <?php if ($error !== ''): ?>
        <p class="tour-error" role="alert"><?= authEscape($error) ?></p>
    <?php endif; ?>
    <?php if ($tour): ?>
        <?php $available = max(0, (int) $tour['available']); ?>
        <section class="card card-body tour-panel" aria-label="Tour details">
            <p><?= authEscape($tour['destination']) ?> &middot; <?= (int) $tour['duration_minutes'] ?> minutes</p>
            <p><?= authEscape(displayDeparture($tour['starts_at'])) ?> (Saudi time)</p>
            <p>SAR <?= authEscape($tour['price_sar']) ?> per guest</p>
            <p><?= nl2br(authEscape($tour['description'])) ?></p>
            <?php if ($tour['starts_at'] <= saudiNow()): ?>
                <p>This tour has already departed.</p>
            <?php elseif ($available === 0): ?>
                <p>This tour is sold out.</p>
            <?php else: ?>
                <p id="seat-count"><?= $available ?> seats available</p>
                <?php if ($userId): ?>
                    <form method="post" class="auth-form tour-form" data-guest-form>
                        <input type="hidden" name="csrf_token" value="<?= authEscape(authToken()) ?>">
                        <input type="hidden" name="booking_request" value="<?= authEscape($formKey) ?>">
                        <label for="guest_count">Number of guests</label>
                        <input type="number" id="guest_count" name="guest_count" min="1" max="<?= $available ?>" step="1"
                               value="<?= authEscape($guestValue) ?>" aria-describedby="seat-count" required>
                        <button type="submit" class="btn">Confirm Booking</button>
                    </form>
                <?php else: ?>
                    <div><a class="btn" href="login.php?tour=<?= $tourId ?>">Log In to Book</a></div>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
<script src="<?= versionedAsset('booking.js') ?>" defer></script>
</body>
</html>
