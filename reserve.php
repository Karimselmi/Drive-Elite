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
    $notes  = $draft['notes'];
    $total  = (float)$draft['total'];

    // Escape dates
    $safeStart = $conn->real_escape_string($start);
    $safeEnd   = $conn->real_escape_string($end);

   
    $conn->begin_transaction();

    try {

        // Lock and check overlap
        $check = $conn->query("
            SELECT id FROM reservations
            WHERE car_id = $carId
            AND status IN ('pending','confirmed')
            AND (start_date <= '$safeEnd' AND end_date >= '$safeStart')
            FOR UPDATE
        ");

        if ($check->num_rows > 0) {
            $conn->rollback();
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
        $stmt->bind_param('iissds', $userId, $carId, $start, $end, $total, $notes);
        $stmt->execute();

        $reservationId = $conn->insert_id;

        // Commit transaction
        $conn->commit();

        unset($_SESSION['booking_draft']);

        flash('success',
            "Booking confirmed! Reservation #$reservationId · "
            . $draft['days'] . ' day' . ($draft['days'] > 1 ? 's' : '')
            . ' · Total: ' . formatPrice($total)
        );

        header('Location: profile.php?tab=reservations');

    } catch (Exception $e) {
        $conn->rollback();
        flash('error', 'Reservation failed. Please try again.');
        header("Location: car.php?id=$carId");
    }

    exit;
}

header('Location: cars.php');
exit;
