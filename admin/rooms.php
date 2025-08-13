<?php
$page_title = "Quản lý Phòng";
require_once 'header.php';

$message = '';
$message_type = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $hotel_id = isset($_POST['hotel_id']) ? $_POST['hotel_id'] : '';
                $room_number = isset($_POST['room_number']) ? $_POST['room_number'] : '';
                $floor_number = isset($_POST['floor_number']) ? $_POST['floor_number'] : '';
                $room_type_name = isset($_POST['name']) ? $_POST['name'] : '';
                $price = isset($_POST['price']) ? $_POST['price'] : '';
                $description = isset($_POST['description']) ? $_POST['description'] : '';
                $amenities = isset($_POST['amenities']) ? $_POST['amenities'] : '';

                if (addRoom($hotel_id, $room_number, $floor_number, $room_type_name, $price, $description, $amenities)) {
                    $message = 'Thêm phòng thành công!';
                    $message_type = 'success';
                } else {
                    $message = 'Có lỗi xảy ra khi thêm phòng!';
                    $message_type = 'danger';
                }
                break;

            case 'edit':
                $room_type_id = $_POST['room_type_id'] ?? '';
                $name = $_POST['name'] ?? '';
                $price = $_POST['price'] ?? '';
                $description = $_POST['description'] ?? '';
                $amenities = $_POST['amenities'] ?? '';

                if (updateRoomType($room_type_id, $name, $price, $description, $amenities)) {
                    $message = 'Cập nhật phòng thành công!';
                    $message_type = 'success';
                } else {
                    $message = 'Có lỗi xảy ra khi cập nhật phòng!';
                    $message_type = 'danger';
                }
                break;
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (deleteRoom($id)) {
        $message = 'Xóa phòng thành công!';
        $message_type = 'success';
    } else {
        $message = 'Có lỗi xảy ra khi xóa phòng!';
        $message_type = 'danger';
    }
}

$rooms = getAllRooms();
$hotels = getAllHotels(); // Fetch hotels for the dropdown
$editing_room = null;

if (isset($_GET['edit'])) {
    $editing_room = getRoomById($_GET['edit']);
}
?>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <?php echo $editing_room ? 'Sửa thông tin loại phòng' : 'Thêm phòng mới'; ?>
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $editing_room ? 'edit' : 'add'; ?>">
                    <?php if ($editing_room): ?>
                        <input type="hidden" name="room_type_id" value="<?php echo $editing_room['room_type_id']; ?>">
                    <?php else: ?>
                        <!-- Fields for adding a new room -->
                        <div class="mb-3">
                            <label for="hotel_id" class="form-label">Khách sạn</label>
                            <select class="form-control" id="hotel_id" name="hotel_id" required>
                                <option value="">Chọn khách sạn</option>
                                <?php foreach ($hotels as $hotel): ?>
                                    <option value="<?php echo $hotel['id']; ?>"><?php echo htmlspecialchars($hotel['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="room_number" class="form-label">Số phòng</label>
                            <input type="text" class="form-control" id="room_number" name="room_number" required>
                        </div>
                        <div class="mb-3">
                            <label for="floor_number" class="form-label">Số tầng</label>
                            <input type="number" class="form-control" id="floor_number" name="floor_number" required>
                        </div>
                        <hr>
                        <h6 class="m-0 font-weight-bold text-info mb-3">Thông tin loại phòng</h6>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên loại phòng</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo $editing_room ? htmlspecialchars($editing_room['room_type_name']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Giá (VNĐ)</label>
                        <input type="number" class="form-control" id="price" name="price" 
                               value="<?php echo $editing_room ? $editing_room['price'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo $editing_room ? htmlspecialchars($editing_room['description']) : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="amenities" class="form-label">Tiện nghi (JSON)</label>
                        <input type="text" class="form-control" id="amenities" name="amenities" 
                               value="<?php echo $editing_room ? htmlspecialchars($editing_room['amenities']) : ''; ?>" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i><?php echo $editing_room ? 'Cập nhật loại phòng' : 'Thêm phòng'; ?>
                        </button>
                        <?php if ($editing_room): ?>
                            <a href="rooms.php" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Hủy
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Danh sách phòng</h6>
            </div>
            <div class="card-body">
                <?php if ($rooms): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Số phòng</th>
                                    <th>Khách sạn</th>
                                    <th>Loại phòng</th>
                                    <th>Giá</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rooms as $room): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                                        <td><?php echo htmlspecialchars($room['hotel_name']); ?></td>
                                        <td><?php echo htmlspecialchars($room['room_type_name']); ?></td>
                                        <td><?php echo number_format($room['price']); ?> VNĐ</td>
                                        <td>
                                            <span class="badge bg-<?php echo $room['status'] == 'available' ? 'success' : 'danger'; ?>">
                                                <?php echo ucfirst($room['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?edit=<?php echo $room['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Sửa
                                            </a>
                                            <a href="javascript:void(0)" onclick="confirmDelete('?delete=<?php echo $room['id']; ?>')" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Xóa
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Chưa có phòng nào.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>