<?php
$page_title = "Liên hệ";
require_once 'header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Vui lòng nhập đầy đủ thông tin';
    } elseif (!isValidEmail($email)) {
        $error = 'Email không hợp lệ';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            
            $success = 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.';
            
            // Clear form data
            $_POST = [];
        } catch (Exception $e) {
            $error = 'Có lỗi xảy ra, vui lòng thử lại sau';
        }
    }
}
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-5 fw-bold">Liên hệ với chúng tôi</h1>
            <p class="lead text-muted">Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mb-5">
            <div class="card shadow border-0">
                <div class="card-body p-5">
                    <h3 class="mb-4">Gửi tin nhắn cho chúng tôi</h3>
                    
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
                    
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Họ tên *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label">Chủ đề *</label>
                                <select class="form-select" id="subject" name="subject" required>
                                    <option value="">Chọn chủ đề</option>
                                    <option value="booking" <?php echo ($_POST['subject'] ?? '') === 'booking' ? 'selected' : ''; ?>>Hỗ trợ đặt phòng</option>
                                    <option value="payment" <?php echo ($_POST['subject'] ?? '') === 'payment' ? 'selected' : ''; ?>>Thanh toán</option>
                                    <option value="complaint" <?php echo ($_POST['subject'] ?? '') === 'complaint' ? 'selected' : ''; ?>>Khiếu nại</option>
                                    <option value="feedback" <?php echo ($_POST['subject'] ?? '') === 'feedback' ? 'selected' : ''; ?>>Góp ý</option>
                                    <option value="other" <?php echo ($_POST['subject'] ?? '') === 'other' ? 'selected' : ''; ?>>Khác</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="message" class="form-label">Nội dung tin nhắn *</label>
                            <textarea class="form-control" id="message" name="message" rows="6" 
                                      placeholder="Nhập nội dung tin nhắn của bạn..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Gửi tin nhắn
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Contact Info -->
            <div class="card shadow border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Thông tin liên hệ</h5>
                    
                    <div class="contact-item mb-3">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                            </div>
                            <div class="ms-3">
                                <h6>Địa chỉ</h6>
                                <p class="text-muted mb-0">67 Đình Thôn, Phường Nam Từ liêm<br>TP. Hà Nội, Việt Nam</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-3">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon">
                                <i class="fas fa-phone text-success"></i>
                            </div>
                            <div class="ms-3">
                                <h6>Điện thoại</h6>
                                <p class="text-muted mb-0">
                                    <a href="tel:0123456789" class="text-decoration-none">1900 6699</a><br>
                                    <a href="tel:0987654321" class="text-decoration-none">0362935169</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-3">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon">
                                <i class="fas fa-envelope text-info"></i>
                            </div>
                            <div class="ms-3">
                                <h6>Email</h6>
                                <p class="text-muted mb-0">
                                    <a href="mailto:info@bookingvn.com" class="text-decoration-none">seo@bookingvn.com</a><br>
                                    <a href="mailto:support@bookingvn.com" class="text-decoration-none">support@bookingvn.com</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon">
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div class="ms-3">
                                <h6>Giờ làm việc</h6>
                                <p class="text-muted mb-0">
                                    Thứ 2 - Thứ 6: 8:00 - 22:00<br>
                                    Thứ 7 - Chủ nhật: 8:00 - 20:00
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- FAQ -->
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Câu hỏi thường gặp</h5>
                    
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Làm thế nào để đặt phòng?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Bạn có thể tìm kiếm khách sạn trên trang chủ, chọn phòng phù hợp và thêm vào giỏ hàng, sau đó tiến hành đặt phòng.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Có thể hủy đặt phòng không?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Tùy thuộc vào chính sách của từng khách sạn. Bạn có thể kiểm tra trong phần chi tiết đặt phòng hoặc liên hệ với chúng tôi.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Có hỗ trợ thanh toán online?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Có, chúng tôi hỗ trợ nhiều hình thức thanh toán như MoMo, chuyển khoản ngân hàng, và thẻ tín dụng.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>