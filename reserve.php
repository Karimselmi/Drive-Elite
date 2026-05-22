<?php

require_once 'config/db.php';
require_once 'includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cars.php');
    exit;
}


if (isset($_POST['car_id']) && !isset($_POST['confirm_booking'])) {
    require 'booking-confirm.php';
    exit;
}


if (isset($_POST['confirm_booking'])) {

    if (!isset($_SESSION['booking_draft'])) {
        flash('error', 'Session expired. Please select your dates again.');
        header('Location: cars.php');
        exit;
    }

    $draft  = $_SESSION['booking_draft'];

    $userId = (int)$_SESSION['user']['id'];
    $carId  = (int)$draft['car_id'];
    $start  = $draft['start_date'];
    $end    = $draft['end_date'];
    $notes  = $draft['notes'] ?? '';
    $total  = (float)$draft['total'];

    try {

        $conn->beginTransaction();

        
        $check = $conn->prepare("
            SELECT id 
            FROM reservations
            WHERE car_id = ?
              AND status IN ('pending','confirmed')
              AND NOT (end_date < ? OR start_date > ?)
            FOR UPDATE
        ");

        $check->execute([$carId, $start, $end]);

        if ($check->rowCount() > 0) {
            $conn->rollBack();
            unset($_SESSION['booking_draft']);

            flash('error', 'This car is already booked for these dates.');
            header("Location: car.php?id=$carId");
            exit;
        }

       
        $stmt = $conn->prepare("
            INSERT INTO reservations
            (user_id, car_id, start_date, end_date, total_price, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, 'pending')
        ");

        $stmt->execute([
            $userId,
            $carId,
            $start,
            $end,
            $total,
            $notes
        ]);

        $reservationId = $conn->lastInsertId();

        $conn->commit();

        unset($_SESSION['booking_draft']);

        flash(
            'success',
            "Booking confirmed! Reservation #$reservationId · "
            . $draft['days'] . ' day' . ($draft['days'] > 1 ? 's' : '')
            . ' · Total: ' . formatPrice($total)
        );

        header('Location: profile.php?tab=reservations');
        exit;

    } catch (Exception $e) {

        $conn->rollBack();

        flash('error', 'Reservation failed. Please try again.');
        header("Location: car.php?id=$carId");
        exit;
    }
}

header('Location: cars.php');
exit;