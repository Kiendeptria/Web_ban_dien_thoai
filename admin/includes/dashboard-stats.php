<?php
/**
 * Dashboard Statistics Cards
 * Displays statistics cards for admin dashboard
 */

if (!isset($stats)) {
    $stats = getDashboardStats($db);
}
?>

<div class="row mb-4 g-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Tổng đơn hàng</h6>
                    <div class="stat-value"><?php echo number_format($stats['total_orders']); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-cart-check-fill" style="font-size: 2.5rem; opacity: 0.2;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-arrow-up text-success"></i> Tất cả đơn hàng
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Doanh thu</h6>
                    <div class="stat-value"><?php echo formatPrice($stats['total_revenue']); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-currency-dollar" style="font-size: 2.5rem; opacity: 0.2;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-check-circle text-success"></i> Đã hoàn thành
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Sản phẩm</h6>
                    <div class="stat-value"><?php echo number_format($stats['total_products']); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-box-seam-fill" style="font-size: 2.5rem; opacity: 0.2;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-grid-3x3-gap"></i> Tổng số sản phẩm
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Khách hàng</h6>
                    <div class="stat-value"><?php echo number_format($stats['total_customers']); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people-fill" style="font-size: 2.5rem; opacity: 0.2;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-person-check"></i> Khách hàng đã đăng ký
                </small>
            </div>
        </div>
    </div>
</div>

<?php if (isset($show_extra_stats) && $show_extra_stats): ?>
<div class="row mb-4 g-4">
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color: #17a2b8;">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Đơn hôm nay</h6>
                    <div class="stat-value" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        <?php echo number_format($stats['today_orders']); ?>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-calendar-day" style="font-size: 2.5rem; opacity: 0.2; color: #17a2b8;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-clock"></i> Hôm nay
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Doanh thu hôm nay</h6>
                    <div class="stat-value"><?php echo formatPrice($stats['today_revenue']); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-cash-coin" style="font-size: 2.5rem; opacity: 0.2;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-calendar-check"></i> Hôm nay
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Hết hàng</h6>
                    <div class="stat-value"><?php echo number_format($stats['out_of_stock']); ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-x-circle-fill" style="font-size: 2.5rem; opacity: 0.2;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-exclamation-triangle text-danger"></i> Cần nhập hàng
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color: #ffc107;">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Sắp hết hàng</h6>
                    <div class="stat-value" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        <?php echo number_format($stats['low_stock']); ?>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 2.5rem; opacity: 0.2; color: #ffc107;"></i>
                </div>
            </div>
            <div class="stat-footer mt-3">
                <small class="text-muted">
                    <i class="bi bi-info-circle text-warning"></i> Dưới 10 sản phẩm
                </small>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


