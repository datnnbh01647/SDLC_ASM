<?php
$page_title = "Quản lý Đặt phòng";
require_once 'header.php';

$message = '';
$message_type = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    
    if (updateBookingStatus($booking_id, $status)) {
        $message = 'Cập nhật trạng thái thành công!';
        $message_type = 'success';
    } else {
        $message = 'Có lỗi xảy ra khi cập nhật trạng thái!';
        $message_type = 'danger';
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (deleteBooking($id)) {
        $message = 'Xóa đặt phòng thành công!';
        $message_type = 'success';
    } else {
        $message = 'Có lỗi xảy ra khi xóa đặt phòng!';
        $message_type = 'danger';
    }
}

$bookings = getAllBookings();
?>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách đặt phòng</h6>
    </div>
    <div class="card-body">
        <?php if ($bookings): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Email</th>
                            <th>Phòng</th>
                            <th>Loại phòng</th>
                            <th>Ngày check-in</th>
                            <th>Ngày check-out</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['user_name'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($booking['user_email'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($booking['room_name'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($booking['room_type'] ?? ''); ?></td>
                                <td><?php echo isset($booking['checkin_date']) ? date('d/m/Y', strtotime($booking['checkin_date'])) : ''; ?></td>
                                <td><?php echo isset($booking['checkout_date']) ? date('d/m/Y', strtotime($booking['checkout_date'])) : ''; ?></td>
                                <td><?php echo isset($booking['total_amount']) ? number_format($booking['total_amount']) . ' VNĐ' : ''; ?></td>
                                <td>
                                    <?php if (isset($booking['status'])): ?>
                                    <span class="badge bg-<?php 
                                        echo $booking['status'] == 'confirmed' ? 'success' : 
                                            ($booking['status'] == 'pending' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php 
                                        switch($booking['status']) {
                                            case 'pending':
                                                echo 'Chờ xác nhận';
                                                break;
                                            case 'confirmed':
                                                echo 'Đã xác nhận';
                                                break;
                                            case 'cancelled':
                                                echo 'Đã hủy';
                                                break;
                                            default:
                                                echo ucfirst($booking['status']);
                                        }
                                        ?>
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo isset($booking['created_at']) ? date('d/m/Y H:i', strtotime($booking['created_at'])) : ''; ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $booking['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="javascript:void(0)" onclick="confirmDelete('?delete=<?php echo $booking['id']; ?>')" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                    
                                    <!-- Status Update Modal -->
                                    <div class="modal fade" id="statusModal<?php echo $booking['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Cập nhật trạng thái đặt phòng #<?php echo $booking['id']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                        <div class="mb-3">
                                                            <label for="status<?php echo $booking['id']; ?>" class="form-label">Trạng thái</label>
                                                            <select class="form-control" id="status<?php echo $booking['id']; ?>" name="status" required>
                                                                <option value="pending" <?php echo ($booking['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                                                                <option value="confirmed" <?php echo ($booking['status'] ?? '') == 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                                                                <option value="cancelled" <?php echo ($booking['status'] ?? '') == 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                                                            </select>
                                                        </div>
                                                        <div class="alert alert-info">
                                                            <strong>Thông tin đặt phòng:</strong><br>
                                                            Khách hàng: <?php echo htmlspecialchars($booking['user_name'] ?? ''); ?><br>
                                                            Phòng: <?php echo htmlspecialchars($booking['room_name'] ?? ''); ?><br>
                                                            Check-in: <?php echo isset($booking['checkin_date']) ? date('d/m/Y', strtotime($booking['checkin_date'])) : ''; ?><br>
                                                            Check-out: <?php echo isset($booking['checkout_date']) ? date('d/m/Y', strtotime($booking['checkout_date'])) : ''; ?>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                        <button type="submit" name="update_status" class="btn btn-primary">
                                                            <i class="fas fa-save me-2"></i>Cập nhật
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">Chưa có đặt phòng nào.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?> 