<?php
require_once 'config.php';

// Hàm kiểm tra đăng nhập
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Hàm lấy thông tin user
function getCurrentUser() {
    global $pdo;
    if (!isLoggedIn()) return null;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Hàm redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Hàm validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Hàm hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Hàm verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Hàm format tiền
function formatPrice($price) {
    return number_format($price, 0, ',', '.') . ' VNĐ';
}

// Hàm lấy tất cả khách sạn
function getAllHotels($limit = null) {
    global $pdo;
    $sql = "SELECT h.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
            FROM hotels h 
            LEFT JOIN reviews r ON h.id = r.hotel_id 
            WHERE h.status = 'active' 
            GROUP BY h.id 
            ORDER BY avg_rating DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

// Hàm tìm kiếm khách sạn
function searchHotels($keyword = '', $location = '', $price_min = 0, $price_max = 999999999) {
    global $pdo;
    
    $sql = "SELECT DISTINCT h.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count,
            MIN(rt.price) as min_price
            FROM hotels h 
            LEFT JOIN reviews r ON h.id = r.hotel_id 
            LEFT JOIN rooms rm ON h.id = rm.hotel_id
            LEFT JOIN room_types rt ON rm.room_type_id = rt.id
            WHERE h.status = 'active'";
    
    $params = [];
    
    if ($keyword) {
        $sql .= " AND h.name LIKE ?";
        $params[] = "%$keyword%";
    }
    
    if ($location) {
        $sql .= " AND h.location LIKE ?";
        $params[] = "%$location%";
    }
    
    $sql .= " GROUP BY h.id HAVING min_price >= ? AND min_price <= ?";
    $params[] = $price_min;
    $params[] = $price_max;
    
    $sql .= " ORDER BY avg_rating DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Hàm lấy chi tiết khách sạn
function getHotelById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT h.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
                          FROM hotels h 
                          LEFT JOIN reviews r ON h.id = r.hotel_id 
                          WHERE h.id = ? 
                          GROUP BY h.id");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Hàm lấy phòng của khách sạn
function getRoomsByHotel($hotel_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT r.*, rt.name as type_name, rt.price, rt.description as type_description
                          FROM rooms r 
                          JOIN room_types rt ON r.room_type_id = rt.id 
                          WHERE r.hotel_id = ? AND r.status = 'available'");
    $stmt->execute([$hotel_id]);
    return $stmt->fetchAll();
}

// Hàm thêm vào giỏ hàng
function addToCart($hotel_id, $room_id, $checkin, $checkout, $guests) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $cart_item = [
        'hotel_id' => $hotel_id,
        'room_id' => $room_id,
        'checkin' => $checkin,
        'checkout' => $checkout,
        'guests' => $guests,
        'added_at' => time()
    ];
    
    $_SESSION['cart'][] = $cart_item;
}

// Hàm lấy số lượng items trong giỏ hàng
function getCartCount() {
    return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
}

// Hàm xóa item khỏi giỏ hàng
function removeFromCart($index) {
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    }
}

// Hàm clear giỏ hàng
function clearCart() {
    unset($_SESSION['cart']);
}
// Hàm lấy đánh giá của khách sạn
function getReviewsByHotelId($hotel_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT r.*, u.full_name, u.avatar 
                          FROM reviews r 
                          JOIN users u ON r.user_id = u.id 
                          WHERE r.hotel_id = ? AND r.status = 'approved' 
                          ORDER BY r.created_at DESC");
    $stmt->execute([$hotel_id]);
    return $stmt->fetchAll();
}

// Hàm lấy lịch sử đặt phòng của user
function getBookingsByUserId($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT b.*, h.name as hotel_name, rt.name as room_type_name, h.location
                          FROM bookings b
                          JOIN hotels h ON b.hotel_id = h.id
                          JOIN room_types rt ON b.room_type_id = rt.id
                          WHERE b.user_id = ? 
                          ORDER BY b.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}
?>