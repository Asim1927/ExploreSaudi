<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function saudiNow(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Asia/Riyadh')))->format('Y-m-d H:i:s');
}

function displayDeparture(string $departure): string
{
    return (new DateTimeImmutable($departure, new DateTimeZone('Asia/Riyadh')))->format('j M Y, g:i a');
}

function upcomingTours(PDO $pdo): array
{
    $query = $pdo->prepare('SELECT id, title, destination, starts_at, price_sar FROM tours WHERE starts_at > ? ORDER BY starts_at, id');
    $query->execute([saudiNow()]);
    return $query->fetchAll();
}

function findTour(PDO $pdo, int $tourId): array|false
{
    $query = $pdo->prepare(
        "SELECT tours.*, capacity - (
            SELECT COALESCE(SUM(guest_count), 0)
            FROM bookings WHERE tour_id = tours.id AND status = 'confirmed'
        ) AS available FROM tours WHERE id = ?"
    );
    $query->execute([$tourId]);
    return $query->fetch();
}

function bookTour(PDO $pdo, int $tourId, int $userId, int $guestCount): ?string
{
    $pdo->beginTransaction();
    try {
        // Serialize reservations for the same departure before counting seats.
        $query = $pdo->prepare('SELECT capacity, starts_at FROM tours WHERE id = ? FOR UPDATE');
        $query->execute([$tourId]);
        $tour = $query->fetch();

        if (!$tour || $tour['starts_at'] <= saudiNow()) {
            return 'This tour is no longer available.';
        }

        $query = $pdo->prepare("SELECT COALESCE(SUM(guest_count), 0) FROM bookings WHERE tour_id = ? AND status = 'confirmed'");
        $query->execute([$tourId]);
        if ($guestCount > (int) $tour['capacity'] - (int) $query->fetchColumn()) {
            return 'There are not enough seats for this booking.';
        }

        $query = $pdo->prepare('INSERT INTO bookings (user_id, tour_id, guest_count) VALUES (?, ?, ?)');
        $query->execute([$userId, $tourId, $guestCount]);
        $pdo->commit();
        return null;
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}

function bookingsForUser(PDO $pdo, int $userId): array
{
    $query = $pdo->prepare(
        'SELECT b.id, b.guest_count, b.status, t.id AS tour_id, t.title, t.destination, t.starts_at
         FROM bookings b JOIN tours t ON t.id = b.tour_id
         WHERE b.user_id = ? ORDER BY b.created_at DESC, b.id DESC'
    );
    $query->execute([$userId]);
    return $query->fetchAll();
}

function cancelUserBooking(PDO $pdo, int $bookingId, int $userId): bool
{
    $query = $pdo->prepare(
        "UPDATE bookings b JOIN tours t ON t.id = b.tour_id
         SET b.status = 'cancelled'
         WHERE b.id = ? AND b.user_id = ? AND b.status = 'confirmed' AND t.starts_at > ?"
    );
    $query->execute([$bookingId, $userId, saudiNow()]);
    return $query->rowCount() === 1;
}
