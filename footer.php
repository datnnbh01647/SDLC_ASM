</div> <!-- End content-wrapper -->
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-3 mt-2"> 
        <style>
            .footer-links a {
                transition: all 0.3s ease;
            }
            .footer-links a:hover {
                color: #007bff !important;
                transform: translateX(5px);
            }
            .social-links a {
                transition: all 0.3s ease;
            }
            .social-links a:hover {
                color: #007bff !important;
                transform: scale(1.2);
            }
            .footer .mb-4 {
                margin-bottom: 0.5rem !important; 
            }
            .footer .py-5 {
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
            }
        </style>
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-2"> <!-- Giảm mb-4 thành mb-2 -->
                    <h5><i class="fas fa-hotel me-2 "></i><?php echo SITE_NAME; ?></h5>
                </div>
                
                <div class="col-md-3 mb-2">
                    <h6><i class="fas fa-concierge-bell me-2"></i>Dịch vụ</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-bed me-2"></i>Đặt phòng khách sạn</a></li>
                        <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-plane me-2"></i>Vé máy bay</a></li>
                        <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-car me-2"></i>Thuê xe tự lái</a></li>
                        <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-map-marked-alt me-2"></i>Tour du lịch</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-2">
                    <h6><i class="fas fa-headset me-2"></i>Hỗ trợ</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-question-circle me-2"></i>Trung tâm trợ giúp</a></li>
                        <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-phone-alt me-2"></i>Hotline: 1900 6699</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-2">
                    <h6><i class="fas fa-address-book me-2"></i>Liên hệ</h6>
                    <div class="contact-info">
                        <p class="text-white mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Trụ sở chính:</strong><br>
                            67 Đình Thôn, Phường Nam Từ Liêm, Hà Nội
                        </p>
                        <p class="text-white mb-2">
                            <i class="fas fa-phone me-2"></i>
                            <strong>Hotline:</strong> 1900 6699
                        </p>
                        <p class="text-white mb-2">
                            <i class="fas fa-mobile-alt me-2"></i>
                            <strong>Di động:</strong> 0362935169
                        </p>
                        <p class="text-white mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            <strong>Email:</strong> datnhu901@hotel.com
                        </p>
                        <p class="text-white mb-0">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Giờ làm việc:</strong> 8:00 - 22:00 (T2-CN)
                        </p>
                    </div>
                </div>
            </div>
            
            <hr class="my-3"> <!-- Giảm my-4 thành my-3 -->
            <div class="text-center">
                <p class="text-muted mb-0">&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="style.css"></script>
</body>
</html>