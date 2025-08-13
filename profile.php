<?php
$page_title = "Hồ sơ cá nhân";
require_once 'header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$current_user = getCurrentUser();
$bookings = getBookingsByUserId($_SESSION['user_id']);

$error = '';
$success = '';
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Xử lý cập nhật thông tin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($full_name) || empty($phone)) {
        $error = 'Vui lòng nhập đầy đủ thông tin';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$full_name, $phone, $_SESSION['user_id']]);
            $success = 'Cập nhật thông tin thành công';
            $current_user = getCurrentUser(); // Refresh user data
        } catch (Exception $e) {
            $error = 'Có lỗi xảy ra, vui lòng thử lại';
        }
    }
}

// Xử lý đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Vui lòng nhập đầy đủ thông tin';
    } elseif (!verifyPassword($current_password, $current_user['password'])) {
        $error = 'Mật khẩu hiện tại không chính xác';
    } elseif (strlen($new_password) < 6) {
        $error = 'Mật khẩu mới phải có ít nhất 6 ký tự';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Mật khẩu xác nhận không khớp';
    } else {
        try {
            $hashed_password = hashPassword($new_password);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $_SESSION['user_id']]);
            $success = 'Đổi mật khẩu thành công';
        } catch (Exception $e) {
            $error = 'Có lỗi xảy ra, vui lòng thử lại';
        }
    }
}
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="profile-avatar mb-3">
                        <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                    <h5><?php echo htmlspecialchars($current_user['full_name']); ?></h5>
                    <p class="text-muted"><?php echo htmlspecialchars($current_user['email']); ?></p>
                    <span class="badge bg-success"><?php echo ucfirst($current_user['role']); ?></span>
                </div>
            </div>
            
            <div class="list-group mt-3">
                <a href="#profile-info" class="list-group-item profile-tab active" data-tab="profile-info">
                    <i class="fas fa-user me-2"></i>Thông tin cá nhân
                </a>
                <a href="#change-password" class="list-group-item profile-tab" data-tab="change-password">
                    <i class="fas fa-key me-2"></i>Đổi mật khẩu
                </a>
                <a href="#booking-history" class="list-group-item profile-tab" data-tab="booking-history">
                    <i class="fas fa-history me-2"></i>Lịch sử đặt phòng
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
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
            
            <!-- Profile Info Tab -->
            <div class="tab-content active" id="profile-info">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-user me-2"></i>Thông tin cá nhân</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">Họ tên</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo htmlspecialchars($current_user['full_name']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($current_user['email']); ?>" disabled>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Số điện thoại</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($current_user['phone']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ngày tham gia</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo date('d/m/Y', strtotime($current_user['created_at'])); ?>" disabled>
                                </div>
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Cập nhật thông tin
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Change Password Tab -->
           <div class="tab-content d-none" id="change-password">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-key me-2"></i>Đổi mật khẩu</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Mật khẩu hiện tại</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Mật khẩu mới</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                                <small class="text-muted">Mật khẩu phải có ít nhất 6 ký tự</small>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Xác nhận mật khẩu mới</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-warning">
                                <i class="fas fa-key me-2"></i>Đổi mật khẩu
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Booking History Tab -->
           <div class="tab-content d-none" id="booking-history">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-history me-2"></i>Lịch sử đặt phòng</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($bookings)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <h5>Chưa có đặt phòng nào</h5>
                                <p class="text-muted">Bạn chưa có lịch sử đặt phòng</p>
                                <a href="index.php" class="btn btn-primary">Đặt phòng ngay</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>                                          
                                            <th>Khách sạn</th>
                                            <th>Ngày</th>
                                            <th>Tổng tiền</th>
                                            <th>TT Đặt phòng</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($bookings as $booking): ?>
                                            <tr>
                                               
                                                <td>
                                                    <strong><?php echo htmlspecialchars($booking['hotel_name']); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($booking['room_type_name']); ?></small>
                                                </td>
                                                <td>
                                                    <?php echo date('d/m/Y', strtotime($booking['checkin_date'])); ?> - 
                                                    <?php echo date('d/m/Y', strtotime($booking['checkout_date'])); ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo formatPrice($booking['total_amount']); ?></strong>
                                                    <?php if($booking['discount_amount'] > 0): ?>
                                                        <br><small class="text-success">Giảm: <?php echo formatPrice($booking['discount_amount']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                              
                                                <td>
                                                    <?php
                                                    $status_class = match($booking['status']) {
                                                        'confirmed' => 'bg-success',
                                                        'pending' => 'bg-warning',
                                                        'cancelled' => 'bg-danger',
                                                        'completed' => 'bg-info',
                                                        default => 'bg-secondary'
                                                    };
                                                    $status_text = match($booking['status']) {
                                                        'confirmed' => 'Đã xác nhận',
                                                        'pending' => 'Chờ xác nhận',
                                                        'cancelled' => 'Đã hủy',
                                                        'completed' => 'Hoàn thành',
                                                        default => 'Không xác định'
                                                    };
                                                    ?>
                                                    <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.profile-tab').forEach(function(tab) {
    tab.addEventListener('click', function(e) {
        e.preventDefault();

        // Ẩn toàn bộ tab content
        document.querySelectorAll('.tab-content').forEach(function(content) {
            content.classList.add('d-none');
            content.classList.remove('active');
        });

        // Xoá active ở tất cả tab menu
        document.querySelectorAll('.profile-tab').forEach(function(t) {
            t.classList.remove('active');
        });

        // Hiển thị tab content tương ứng
        const tabId = this.getAttribute('data-tab');
        const target = document.getElementById(tabId);
        if (target) {
            target.classList.remove('d-none');
            target.classList.add('active');
        }

        // Đánh dấu tab hiện tại là active
        this.classList.add('active');
    });
});
</script>

<?php require_once 'footer.php'; ?>