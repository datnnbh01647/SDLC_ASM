<?php
require_once '../config.php';

// Check if admin is logged in
function checkAdminLogin() {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        header('Location: ../login.php');
        exit();
    }
}

// Get all hotels
function getAllHotels() {
    global $pdo;
    $stmt = $pdo->query("SELECT id, name FROM hotels ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all rooms with details
function getAllRooms() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT 
            r.id, r.room_number, r.floor_number, r.status, 
            h.name as hotel_name, 
            rt.name as room_type_name, rt.price, rt.description, rt.amenities, rt.id as room_type_id
        FROM rooms r
        JOIN hotels h ON r.hotel_id = h.id
        JOIN room_types rt ON r.room_type_id = rt.id
        ORDER BY r.id DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get room details by room ID
function getRoomById($id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT 
            r.id, r.room_number, r.floor_number, r.status, r.hotel_id,
            rt.name as room_type_name, rt.price, rt.description, rt.amenities, rt.id as room_type_id
        FROM rooms r
        JOIN room_types rt ON r.room_type_id = rt.id
        WHERE r.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Add new room (creates a room_type and a room)
function addRoom($hotel_id, $room_number, $floor_number, $room_type_name, $price, $description, $amenities) {
    global $pdo;
    try {
        $pdo->beginTransaction();

        // 1. Create new room_type
        $stmt_type = $pdo->prepare(
            "INSERT INTO room_types (name, description, price, amenities) VALUES (?, ?, ?, ?)"
        );
        $stmt_type->execute([$room_type_name, $description, $price, $amenities]);
        $room_type_id = $pdo->lastInsertId();

        // 2. Create new room
        $stmt_room = $pdo->prepare(
            "INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_number, status) VALUES (?, ?, ?, ?, 'available')"
        );
        $stmt_room->execute([$hotel_id, $room_type_id, $room_number, $floor_number]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Error adding room: " . $e->getMessage() . " | Data: " . json_encode(func_get_args()));
        return false;
    }
}

// Update room type details
function updateRoomType($room_type_id, $name, $price, $description, $amenities) {
    global $pdo;
    try {
        $stmt = $pdo->prepare(
            "UPDATE room_types SET name = ?, price = ?, description = ?, amenities = ? WHERE id = ?"
        );
        $result = $stmt->execute([$name, $price, $description, $amenities, $room_type_id]);
        if (!$result) {
            error_log("Error updating room type: " . json_encode($stmt->errorInfo()) . " | Data: " . json_encode(func_get_args()));
        }
        return $result;
    } catch (Exception $e) {
        error_log("Exception updating room type: " . $e->getMessage() . " | Data: " . json_encode(func_get_args()));
        return false;
    }
}

// Delete room
function deleteRoom($id) {
    global $pdo;
    // This only deletes the room, not the room_type. 
    // You might want to add logic to delete the room_type if no other rooms are using it.
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
    return $stmt->execute([$id]);
}

// Get all bookings
function getAllBookings() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT b.*, r.room_number as room_name, rt.name as room_type, u.full_name as user_name, u.email as user_email
        FROM bookings b
        LEFT JOIN rooms r ON b.room_id = r.id
        LEFT JOIN room_types rt ON b.room_type_id = rt.id
        LEFT JOIN users u ON b.user_id = u.id
        ORDER BY b.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get booking by ID
function getBookingById($id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT b.*, r.room_number as room_name, rt.name as room_type, u.full_name as user_name, u.email as user_email
        FROM bookings b
        LEFT JOIN rooms r ON b.room_id = r.id
        LEFT JOIN room_types rt ON b.room_type_id = rt.id
        LEFT JOIN users u ON b.user_id = u.id
        WHERE b.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Update booking status
function updateBookingStatus($id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $id]);
}

// Delete booking
function deleteBooking($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    return $stmt->execute([$id]);
}

// Upload image
function uploadImage($file) {
    $target_dir = "../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    }
    return false;
}

// Get statistics
function getStats() {
    global $pdo;
    
    $stats = [];
    
    // Total rooms
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM rooms");
    $stats['total_rooms'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Available rooms
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM rooms WHERE status = 'available'");
    $stats['available_rooms'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total bookings
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings");
    $stats['total_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Pending bookings
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
    $stats['pending_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    return $stats;
}
?>