<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/tours-data.php';
require __DIR__ . '/includes/admin-tours.php';
startAuthSession();

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    authRedirect('login.php');
}

try {
    $pdo = connectDatabase();
    $role = $pdo->prepare('SELECT role FROM users WHERE id = ?');
    $role->execute([$userId]);
    if ($role->fetchColumn() !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
} catch (PDOException $exception) {
    error_log('Explore Saudi admin authorization database error: ' . $exception->getCode());
    http_response_code(503);
    exit('Administration is temporarily unavailable.');
}

$pageTitle = 'Tour Administration';
$error = '';
$notice = $_SESSION['admin_notice'] ?? '';
unset($_SESSION['admin_notice']);
$fields = array_fill_keys(['title', 'destination', 'description', 'starts_at', 'duration_minutes', 'price_sar', 'capacity'], '');
$tours = [];
$bookings = [];
$editId = null;
$showForm = false;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = authInput('action');
        $id = filter_input(INPUT_POST, 'tour_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!validAuthToken()) {
            http_response_code(403);
            $error = 'Your form has expired. Please try again.';
        } elseif ($action === 'delete' && $id) {
            try {
                $statement = $pdo->prepare('DELETE FROM tours WHERE id = ?');
                $statement->execute([$id]);
                if ($statement->rowCount() === 1) {
                    $_SESSION['admin_notice'] = 'Tour deleted.';
                    authRedirect('admin.php');
                }
                $error = 'Tour not found.';
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) !== 1451) {
                    throw $exception;
                }
                $error = 'This tour has booking history and cannot be deleted.';
            }
        } elseif ($action === 'create' || ($action === 'update' && $id)) {
            $showForm = true;
            $editId = $action === 'update' ? $id : null;
            foreach (array_keys($fields) as $field) {
                $fields[$field] = trim(authInput($field));
            }
            $values = validateAdminTour($fields);
            if ($values === null) {
                $error = 'Check the tour details, departure date, price, duration, and capacity.';
            } else {
                $error = saveAdminTour($pdo, $values, $editId) ?? '';
                if ($error === '') {
                    $_SESSION['admin_notice'] = $editId ? 'Tour updated.' : 'Tour added.';
                    authRedirect('admin.php');
                }
            }
        } else {
            http_response_code(400);
            $error = 'Invalid tour action.';
        }
    } elseif (isset($_GET['edit'])) {
        $id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $tour = $id ? findTour($pdo, $id) : false;
        if (!$tour) {
            http_response_code(404);
            $error = 'Tour not found.';
        } else {
            $editId = $id;
            $showForm = true;
            foreach (array_keys($fields) as $field) {
                $fields[$field] = (string) $tour[$field];
            }
            $fields['starts_at'] = str_replace(' ', 'T', substr($fields['starts_at'], 0, 16));
        }
    } else {
        $showForm = isset($_GET['add']);
    }

    $tours = $pdo->query('SELECT id, title, destination, starts_at, price_sar, capacity FROM tours ORDER BY starts_at, id')->fetchAll();
    $bookings = $pdo->query(
        'SELECT b.id, b.guest_count, b.status, t.title, t.starts_at, u.full_name, u.email
         FROM bookings b JOIN tours t ON t.id = b.tour_id JOIN users u ON u.id = b.user_id
         ORDER BY b.created_at DESC, b.id DESC'
    )->fetchAll();
} catch (PDOException $exception) {
    error_log('Explore Saudi admin database error: ' . $exception->getCode());
    http_response_code(503);
    $error = 'Administration is temporarily unavailable. Please try again later.';
}

$formLabels = [
    'title' => 'Tour title', 'destination' => 'Destination', 'description' => 'Description',
    'starts_at' => 'Departure (Saudi time)', 'duration_minutes' => 'Duration in minutes',
    'price_sar' => 'Price per guest (SAR)', 'capacity' => 'Seat capacity',
];

require __DIR__ . '/includes/tour-header.php';
?>
<main id="main" class="container tour-page">
    <h1>Tour Administration</h1>
    <?php if ($notice !== ''): ?>
        <p role="status"><?= authEscape($notice) ?></p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p class="tour-error" role="alert"><?= authEscape($error) ?></p>
    <?php endif; ?>
    <p><a class="btn" href="admin.php?add=1">Add Tour</a> <a href="#admin-bookings">View Bookings</a></p>
    <?php if ($showForm): ?>
        <section class="card card-body tour-panel" aria-labelledby="tour-form-title">
            <h2 id="tour-form-title"><?= $editId ? 'Edit Tour' : 'Add Tour' ?></h2>
            <form action="admin.php" method="post" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= authEscape(authToken()) ?>">
                <input type="hidden" name="action" value="<?= $editId ? 'update' : 'create' ?>">
                <?php if ($editId): ?>
                    <input type="hidden" name="tour_id" value="<?= $editId ?>">
                <?php endif; ?>
                <?php foreach ($formLabels as $field => $label): ?>
                    <label for="<?= $field ?>"><?= $label ?></label>
                    <?php if ($field === 'description'): ?>
                        <textarea id="description" name="description" rows="4" required><?= authEscape($fields[$field]) ?></textarea>
                    <?php else: ?>
                        <?php $attributes = match ($field) {
                            'title' => 'maxlength="160"',
                            'destination' => 'maxlength="100"',
                            'starts_at' => 'type="datetime-local"',
                            'price_sar' => 'type="number" min="0" max="99999999.99" step="0.01"',
                            default => 'type="number" min="1" max="65535" step="1"',
                        }; ?>
                        <input id="<?= $field ?>" name="<?= $field ?>" <?= $attributes ?> value="<?= authEscape($fields[$field]) ?>" required>
                    <?php endif; ?>
                <?php endforeach; ?>
                <button type="submit" class="btn">Save Tour</button>
                <a href="admin.php">Cancel</a>
            </form>
        </section>
    <?php endif; ?>
    <section class="tour-panel" aria-labelledby="admin-tours">
        <h2 id="admin-tours">Manage Tours</h2>
        <?php if (!$tours): ?>
            <p>No tours to display.</p>
        <?php endif; ?>
        <div class="cards">
            <?php foreach ($tours as $tour): ?>
                <article class="card card-body tour-panel">
                    <h3><a href="tour.php?id=<?= (int) $tour['id'] ?>"><?= authEscape($tour['title']) ?></a></h3>
                    <p><?= authEscape($tour['destination']) ?> &middot; <?= authEscape(displayDeparture($tour['starts_at'])) ?></p>
                    <p>SAR <?= authEscape($tour['price_sar']) ?> per guest &middot; <?= (int) $tour['capacity'] ?> seats</p>
                    <div class="admin-actions">
                        <a class="btn" href="admin.php?edit=<?= (int) $tour['id'] ?>">Edit</a>
                        <form method="post" data-confirm-delete>
                            <input type="hidden" name="csrf_token" value="<?= authEscape(authToken()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="tour_id" value="<?= (int) $tour['id'] ?>">
                            <button class="btn tour-button" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="tour-panel" aria-labelledby="admin-bookings">
        <h2 id="admin-bookings">Bookings</h2>
        <?php if (!$bookings): ?>
            <p>No bookings to display.</p>
        <?php endif; ?>
        <div class="cards">
            <?php foreach ($bookings as $booking): ?>
                <article class="card card-body tour-panel">
                    <h3><?= authEscape($booking['title']) ?></h3>
                    <p><?= authEscape($booking['full_name']) ?> &middot; <?= authEscape($booking['email']) ?></p>
                    <p><?= authEscape(displayDeparture($booking['starts_at'])) ?></p>
                    <p>Booking #<?= (int) $booking['id'] ?> &middot; <?= (int) $booking['guest_count'] ?> guests &middot; <?= authEscape(ucfirst($booking['status'])) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<script src="<?= versionedAsset('admin.js') ?>" defer></script>
</body>
</html>
