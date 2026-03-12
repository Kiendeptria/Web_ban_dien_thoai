<?php
/**
 * Get Dashboard Statistics
 * Returns array of statistics for admin dashboard
 */

function getDashboardStats($db)
{
    $stats = [];

    // Total orders
    $stmt = $db->query("SELECT COUNT(*) FROM Orders");
    $stats['total_orders'] = $stmt->fetchColumn();

    // Total revenue
    $stmt = $db->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'");
    $stats['total_revenue'] = $stmt->fetchColumn() ?: 0;

    // Total products
    $stmt = $db->query("SELECT COUNT(*) FROM product");
    $stats['total_products'] = $stmt->fetchColumn();

    // Total customers
    $stmt = $db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
    $stats['total_customers'] = $stmt->fetchColumn();

    // Pending orders
    $stmt = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
    $stats['pending_orders'] = $stmt->fetchColumn();

    // Today's orders
    $stmt = $db->query("SELECT COUNT(*) FROM orders WHERE DATE(order_date) = CURDATE()");
    $stats['today_orders'] = $stmt->fetchColumn();

    // Today's revenue
    $stmt = $db->query("SELECT SUM(total_amount) FROM orders WHERE DATE(order_date) = CURDATE() AND status = 'completed'");
    $stats['today_revenue'] = $stmt->fetchColumn() ?: 0;

    // Average order value
    $stats['avg_order_value'] = $stats['total_orders'] > 0
        ? ($stats['total_revenue'] / $stats['total_orders'])
        : 0;

    // Products out of stock
    $stmt = $db->query("SELECT COUNT(*) FROM product WHERE stock <= 5");
    $stats['out_of_stock'] = $stmt->fetchColumn();

    // Low stock products (stock < 10)
    $stmt = $db->query("SELECT COUNT(*) FROM product WHERE stock > 0 AND stock < 10");
    $stats['low_stock'] = $stmt->fetchColumn();

    return $stats;
}

function getRecentOrders($db, $limit = 10)
{
    $stmt = $db->prepare("SELECT o.*, u.name as user_name 
                          FROM Orders o 
                          LEFT JOIN users u ON o.user_id = u.id 
                          ORDER BY o.order_date DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}


