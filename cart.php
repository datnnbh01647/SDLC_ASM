<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
$page_title = "Giỏ hàng";
require_once 'header.php';



$error = '';
$success = '';
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Xử lý xóa item khỏi giỏ hàng
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    removeFromCart($_GET['remove']);
    // Unset coupon when cart changes
    unset($_SESSION['coupon_code']);
    unset($_SESSION['discount_amount']);
    $success = 'Đã xóa khỏi giỏ hàng';
}

// Lấy chi tiết các item trong giỏ hàng và tính tổng ban đầu
$cart_items = [];
$total_cart = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $index => $item) {
        try {
            $stmt = $pdo->prepare("SELECT r.*, rt.name as room_type, rt.price, rt.description, h.name as hotel_name, h.location 
                                  FROM rooms r 
                                  JOIN room_types rt ON r.room_type_id = rt.id 
                                  JOIN hotels h ON r.hotel_id = h.id 
                                  WHERE r.id = ?");
            $stmt->execute([$item['room_id']]);
            $room = $stmt->fetch();

            if ($room) {
                $checkin = new DateTime($item['checkin']);
                $checkout = new DateTime($item['checkout']);
                $days = $checkout->diff($checkin)->days > 0 ? $checkout->diff($checkin)->days : 1;
                $subtotal = $room['price'] * $days;

                $cart_items[] = [
                    'index' => $index,
                    'room' => $room,
                    'checkin' => $item['checkin'],
                    'checkout' => $item['checkout'],
                    'guests' => $item['guests'],
                    'days' => $days,
                    'subtotal' => $subtotal
                ];
                $total_cart += $subtotal;
            }
        } catch (Exception $e) {
            // Bỏ qua các mục không hợp lệ
        }
    }
}

// Khởi tạo biến giảm giá
$discount_amount = 0;
$coupon_code = '';
$final_total = $total_cart;

// Xử lý áp dụng mã giảm giá
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_coupon'])) {
    $coupon_code = trim($_POST['coupon_code']);
    if (!empty($coupon_code)) {
        $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND status = 'active' AND start_date <= CURDATE() AND end_date >= CURDATE() AND used_count < usage_limit");
        $stmt->execute([$coupon_code]);
        $coupon = $stmt->fetch();

        if ($coupon) {
            if ($total_cart >= $coupon['min_amount']) {
                $calculated_discount = 0;
                if ($coupon['discount_type'] == 'percentage') {
                    $calculated_discount = $total_cart * ($coupon['discount_value'] / 100);
                } else { // fixed
                    $calculated_discount = $coupon['discount_value'];
                }

                if (isset($coupon['max_discount']) && $calculated_discount > $coupon['max_discount']) {
                    $calculated_discount = $coupon['max_discount'];
                }

                $_SESSION['discount_amount'] = $calculated_discount;
                $_SESSION['coupon_code'] = $coupon_code;
                $success = 'Áp dụng mã giảm giá thành công!';
            } else {
                $error = 'Đơn hàng chưa đạt giá trị tối thiểu để áp dụng mã này.';
                unset($_SESSION['discount_amount']);
                unset($_SESSION['coupon_code']);
            }
        } else {
            $error = 'Mã giảm giá không hợp lệ hoặc đã hết hạn.';
            unset($_SESSION['discount_amount']);
            unset($_SESSION['coupon_code']);
        }
    } else {
        $error = 'Vui lòng nhập mã giảm giá.';
    }
}

// Kiểm tra mã giảm giá trong session
if (isset($_SESSION['coupon_code']) && isset($_SESSION['discount_amount'])) {
    $coupon_code = $_SESSION['coupon_code'];
    $discount_amount = $_SESSION['discount_amount'];
    // Đảm bảo giảm giá không lớn hơn tổng giỏ hàng
    if ($discount_amount > $total_cart) {
        $discount_amount = $total_cart;
    }
    $final_total = $total_cart - $discount_amount;
}


// Xử lý đặt phòng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_rooms'])) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }

    $payment_method = $_POST['payment_method'] ?? 'cod';

    if (empty($cart_items)) {
        $error = 'Giỏ hàng trống';
    } else {
        try {
            $pdo->beginTransaction();

            foreach ($cart_items as $item) {
                // Tính toán số tiền cuối cùng cho mỗi mục sau khi đã trừ chiết khấu theo tỷ lệ
                $item_subtotal = $item['subtotal'];
                $item_discount = ($item_subtotal / $total_cart) * $discount_amount;
                $final_item_amount = $item_subtotal - $item_discount;

                // Tạo booking
                $booking_code = uniqid('BK');
                $stmt = $pdo->prepare("INSERT INTO bookings 
                    (booking_code, user_id, hotel_id, room_id, room_type_id, checkin_date, checkout_date, guests, total_amount, status, created_at, discount_amount, coupon_code, payment_method) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW(), ?, ?, ?)");
                $stmt->execute([
                    $booking_code,
                    $_SESSION['user_id'],
                    $item['room']['hotel_id'],
                    $item['room']['id'],
                    $item['room']['room_type_id'],
                    $item['checkin'],
                    $item['checkout'],
                    $item['guests'],
                    $final_item_amount,
                    $item_discount,
                    $coupon_code,
                    $payment_method
                ]);
            }

            $pdo->commit();
            clearCart();
            unset($_SESSION['coupon_code']);
            unset($_SESSION['discount_amount']);

            $success = 'Đặt phòng thành công! Chúng tôi sẽ liên hệ với bạn sớm nhất.';
            echo "<script>setTimeout(() => window.location.href = 'profile.php', 3000);</script>";
        } catch (Exception $e) {
            $pdo->rollback();
            $error = 'Có lỗi xảy ra khi đặt phòng: ' . $e->getMessage();
        }
    }
}

// Tạo dữ liệu QR code cho thanh toán online
$qr_code_data = '';
if (!empty($cart_items)) {
    $qr_code_data = json_encode([
        'amount' => $final_total,
        'currency' => 'VND',
        'description' => 'Thanh toan dat phong khach san',
        'merchant' => 'Hotel Booking System',
        'timestamp' => time()
    ]);
}

?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-shopping-cart me-2"></i>Giỏ hàng</h2>
                <a href="index.php" class="btn btn-outline-primary">
                    <i class="fas fa-plus me-2"></i>Tiếp tục đặt phòng
                </a>
            </div>
        </div>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($cart_items)): ?>
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                <h3>Giỏ hàng trống</h3>
                <p class="text-muted mb-4">Bạn chưa có phòng nào trong giỏ hàng</p>
                <a href="index.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-search me-2"></i>Tìm phòng ngay
                </a>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5>Chi tiết đặt phòng (<?php echo count($cart_items); ?> phòng)</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item border rounded p-3 mb-3">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="mb-1"><?php echo htmlspecialchars($item['room']['hotel_name']); ?></h6>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <?php echo htmlspecialchars($item['room']['location']); ?>
                                </p>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <small class="text-muted">Loại phòng:</small><br>
                                        <strong><?php echo htmlspecialchars($item['room']['room_type']); ?></strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted">Số khách:</small><br>
                                        <strong><?php echo $item['guests']; ?> người</strong>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-sm-6">
                                        <small class="text-muted">Ngày nhận phòng:</small><br>
                                        <strong><?php echo date('d/m/Y', strtotime($item['checkin'])); ?></strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted">Ngày trả phòng:</small><br>
                                        <strong><?php echo date('d/m/Y', strtotime($item['checkout'])); ?></strong>
                                    </div>
                                </div>
                                <small class="text-info"><?php echo $item['days']; ?> đêm</small>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="price-info mb-2">
                                    <div><?php echo formatPrice($item['room']['price']); ?>/đêm</div>
                                    <strong class="text-primary"><?php echo formatPrice($item['subtotal']); ?></strong>
                                </div>
                                <a href="?remove=<?php echo $item['index']; ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Bạn có chắc muốn xóa?')">
                                    <i class="fas fa-trash"></i> Xóa
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top">
                <div class="card-header">
                    <h5>Tổng kết đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="summary-row">
                        <span>Tổng tiền phòng:</span>
                        <strong><?php echo formatPrice($total_cart); ?></strong>
                    </div>

                    <form method="POST" action="" class="mt-3 mb-3">
                        <label for="coupon_code" class="form-label">Mã giảm giá</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="coupon_code" name="coupon_code"
                                placeholder="Nhập mã" value="<?php echo htmlspecialchars($coupon_code); ?>">
                            <button class="btn btn-outline-primary" type="submit" name="apply_coupon">Áp dụng</button>
                        </div>
                    </form>

                    <?php if ($discount_amount > 0): ?>
                    <div class="summary-row text-success">
                        <span>Giảm giá (<?php echo htmlspecialchars($coupon_code); ?>):</span>
                        <strong>-<?php echo formatPrice($discount_amount); ?></strong>
                    </div>
                    <?php endif; ?>

                    <hr>
                    <div class="summary-row total">
                        <span>Tổng thanh toán:</span>
                        <h4 class="text-primary mb-0"><?php echo formatPrice($final_total); ?></h4>
                    </div>

                    <?php if (isLoggedIn()): ?>

                    <form method="POST" class="mt-3">
                        <div class="mt-3">
                            <label class="form-label">Chọn phương thức thanh toán:</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payment_cod"
                                    value="cod" checked>
                                <label class="form-check-label" for="payment_cod">
                                    Thanh toán khi nhận phòng
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payment_online"
                                    value="online">
                                <label class="form-check-label" for="payment_online">
                                    Thanh toán online
                                </label>
                            </div>
                        </div>

                        <!-- QR Code Section -->
                        <div id="qr-code-section" class="mt-3" style="display: none;">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="fas fa-qrcode me-2"></i>Mã QR Thanh toán</h6>
                                </div>
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <img src="https://tailieugiaovien.com.vn/assets/images/qr_code.png?id=1"
                                            style="max-width: 200px;">
                                    </div>
                                    <div id="qr-code-container" class="mb-3">
                                        <!-- QR code will be generated here -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="book_rooms" class="btn btn-primary w-100 btn-lg mt-3">
                            <i class="fas fa-credit-card me-2"></i> Xác nhận thanh toán và Đặt phòng ngay
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="mt-3">
                        <p class="text-muted text-center mb-3">Vui lòng đăng nhập để đặt phòng</p>
                        <a href="login.php" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                        </a>
                        <div class="text-center mt-2">
                            <small>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Include QR Code library -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const qrSection = document.getElementById('qr-code-section');

    paymentMethods.forEach(function(method) {
        method.addEventListener('change', function() {
            if (this.value === 'online') {
                qrSection.style.display = 'block';
                generateQRCode();
                // Scroll to QR section
                qrSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            } else {
                qrSection.style.display = 'none';
            }
        });
    });
});

function generateQRCode() {
    const qrContainer = document.getElementById('qr-code-container');
    qrContainer.innerHTML = '';

    // Tạo dữ liệu QR code
    const qrData = <?php echo json_encode($qr_code_data); ?>;

    // Tạo QR code
    QRCode.toCanvas(qrContainer, qrData, {
        width: 200,
        margin: 2,
        color: {
            dark: '#000000',
            light: '#FFFFFF'
        }
    }, function(error) {
        if (error) {
            qrContainer.innerHTML =
                '<div class="alert alert-warning">Không thể tạo mã QR. Vui lòng thử lại.</div>';
        }
    });
}
</script>

<?php require_once 'footer.php'; ?>