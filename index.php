<?php
$page_title = "Trang chủ";
require_once 'header.php';

// Xử lý form tìm kiếm
$hotels = [];
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keyword = $_POST['keyword'] ?? '';
    $location = $_POST['location'] ?? '';
    $price_min = $_POST['price_min'] ?? 0;
    $price_max = $_POST['price_max'] ?? 999999999;
    
    $hotels = searchHotels($keyword, $location, $price_min, $price_max);
    $search_performed = true;
} else {
    // Hiển thị khách sạn nổi bật
    $hotels = getAllHotels(6);
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h1 class="display-4 fw-bold mb-4">Tìm & Đặt Phòng Khách Sạn</h1>
                    <p class="lead mb-5">Khám phá hàng ngàn khách sạn với giá tốt nhất tại Việt Nam</p>
                    
                    <!-- Search Form -->
                    <div class="search-card">
                        <form method="POST" class="d-flex align-items-center gap-3">
                            <div class="flex-fill">
                                <input type="text" class="form-control" name="keyword" 
                                       placeholder="Tên khách sạn..." 
                                       value="<?php echo htmlspecialchars($_POST['keyword'] ?? ''); ?>">
                            </div>
                            <div class="flex-fill">
                                <input type="text" class="form-control" name="location" 
                                       placeholder="Địa điểm..." 
                                       value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                            </div>
                            <div class="flex-fill">
                                <input type="number" class="form-control" name="price_min" 
                                       placeholder="Giá từ..." 
                                       value="<?php echo $_POST['price_min'] ?? ''; ?>">
                            </div>
                            <div class="flex-fill">
                                <input type="number" class="form-control" name="price_max" 
                                       placeholder="Giá đến..." 
                                       value="<?php echo $_POST['price_max'] ?? ''; ?>">
                            </div>
                            <div>
                                <button type="submit" class="btn btn-search-custom">
                                    <div class="search-icon">
                                        <i class="fas fa-search"></i>
                                    </div>
                                    <div class="search-text">
                                        <span>Tìm</span><br>
                                        <span>kiếm</span>
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hotels Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-5">
                    <?php echo $search_performed ? 'Kết quả tìm kiếm' : 'Khách sạn nổi bật'; ?>
                    <span class="text-muted">(<?php echo count($hotels); ?> kết quả)</span>
                </h2>
            </div>
        </div>
        
        <div class="row">
            <?php if (empty($hotels)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>Không tìm thấy khách sạn nào</h4>
                    <p class="text-muted">Vui lòng thử lại với từ khóa khác</p>
                </div>
            <?php else: ?>
                <?php foreach ($hotels as $hotel): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="hotel-card">
                            <div class="hotel-image">
                                <img src="<?php echo $hotel['image'] ?: 'https://images.pexels.com/photos/164595/pexels-photo-164595.jpeg?auto=compress&cs=tinysrgb&w=400'; ?>" 
                                     alt="<?php echo htmlspecialchars($hotel['name']); ?>" 
                                     class="card-img-top">
                                <div class="hotel-rating">
                                    <?php 
                                    $rating = round($hotel['avg_rating'] ?? 0, 1);
                                    for ($i = 1; $i <= 5; $i++): 
                                    ?>
                                        <i class="fas fa-star <?php echo $i <= $rating ? 'text-warning' : 'text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                    <span class="ms-1"><?php echo $rating; ?></span>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($hotel['name']); ?></h5>
                                <p class="card-text text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <?php echo htmlspecialchars($hotel['location']); ?>
                                </p>
                                <p class="card-text"><?php echo htmlspecialchars(substr($hotel['description'], 0, 100)) . '...'; ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <span class="price-amount"><?php echo formatPrice($hotel['min_price'] ?? 500000); ?></span>
                                        <small class="text-muted">/đêm</small>
                                    </div>
                                    <a href="hotel-detail.php?id=<?php echo $hotel['id']; ?>" class="btn btn-primary">
                                        Xem chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2>Tại sao chọn <?php echo SITE_NAME; ?>?</h2>
                <p class="text-muted">Chúng tôi cam kết mang đến trải nghiệm đặt phòng tốt nhất</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-tags fa-3x text-primary mb-3"></i>
                </div>
                <h4>Giá tốt nhất</h4>
                <p class="text-muted">Cam kết giá tốt nhất thị trường với nhiều ưu đãi hấp dẫn</p>
            </div>
            
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-clock fa-3x text-success mb-3"></i>
                </div>
                <h4>Đặt phòng nhanh chóng</h4>
                <p class="text-muted">Quy trình đặt phòng đơn giản, nhanh chóng chỉ trong vài phút</p>
            </div>
            
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-headset fa-3x text-info mb-3"></i>
                </div>
                <h4>Hỗ trợ 24/7</h4>
                <p class="text-muted">Đội ngũ chăm sóc khách hàng luôn sẵn sàng hỗ trợ bạn</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>

<style>
.btn-search-custom {
    background: #ffc107;
    border: none;
    border-radius: 8px;
    padding: 15px 20px;
    min-width: 80px;
    height: 80px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.btn-search-custom:hover {
    background: #ffb300;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.search-icon {
    font-size: 18px;
    color: #000;
    margin-bottom: 2px;
}

.search-text {
    font-size: 12px;
    font-weight: 600;
    color: #000;
    text-align: center;
    line-height: 1.2;
}

.search-text span {
    display: block;
}

@media (max-width: 768px) {
    .btn-search-custom {
        height: 70px;
        min-width: 70px;
        padding: 10px 15px;
    }
    
    .search-icon {
        font-size: 16px;
    }
    
    .search-text {
        font-size: 11px;
    }
}
</style>