<?php

declare(strict_types=1);

function validateAdminTour(array $fields): ?array
{
    $startsAt = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $fields['starts_at'], new DateTimeZone('Asia/Riyadh'));
    $duration = filter_var($fields['duration_minutes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
    $capacity = filter_var($fields['capacity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
    if ($fields['title'] === '' || mb_strlen($fields['title']) > 160
        || $fields['destination'] === '' || mb_strlen($fields['destination']) > 100
        || $fields['description'] === '' || strlen($fields['description']) > 65535
        || !$startsAt || $startsAt->format('Y-m-d\TH:i') !== $fields['starts_at']
        || (int) $startsAt->format('Y') < 1000
        || $duration === false || $capacity === false
        || !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $fields['price_sar'])) {
        return null;
    }

    return [
        $fields['title'], $fields['destination'], $fields['description'],
        $startsAt->format('Y-m-d H:i:s'), $duration, $fields['price_sar'], $capacity,
    ];
}

function saveAdminTour(PDO $pdo, array $values, ?int $id): ?string
{
    if ($id === null) {
        $statement = $pdo->prepare(
            'INSERT INTO tours (title, destination, description, starts_at, duration_minutes, price_sar, capacity)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute($values);
        return null;
    }

    $pdo->beginTransaction();
    try {
        // Use the same departure lock as the booking operation.
        $statement = $pdo->prepare('SELECT id FROM tours WHERE id = ? FOR UPDATE');
        $statement->execute([$id]);
        if (!$statement->fetchColumn()) {
            return 'Tour not found.';
        }

        $statement = $pdo->prepare("SELECT COALESCE(SUM(guest_count), 0) FROM bookings WHERE tour_id = ? AND status = 'confirmed'");
        $statement->execute([$id]);
        if ((int) $statement->fetchColumn() > $values[6]) {
            return 'Capacity cannot be lower than the number of confirmed guests.';
        }

        $statement = $pdo->prepare(
            'UPDATE tours SET title = ?, destination = ?, description = ?, starts_at = ?,
             duration_minutes = ?, price_sar = ?, capacity = ? WHERE id = ?'
        );
        $statement->execute([...$values, $id]);
        $pdo->commit();
        return null;
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}
