<?php
session_start();
include 'db/db_connect.php';

// get all muna mga bago
$res = $conn->query("SELECT * FROM sales ORDER BY id DESC");

$low_stock_result = $conn->query("SELECT COUNT(*) as count FROM inventory WHERE quantity <= reorder_level");
$low_stock_count = $low_stock_result ? $low_stock_result->fetch_assoc()['count'] : 0;
$expired_result = $conn->query("SELECT COUNT(*) as count FROM inventory WHERE expiration_date < CURDATE()");
$expired_count = $expired_result ? $expired_result->fetch_assoc()['count'] : 0;
$expiring_result = $conn->query("SELECT COUNT(*) as count FROM inventory WHERE expiration_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)");
$expiring_count = $expiring_result ? $expiring_result->fetch_assoc()['count'] : 0;
$show_alerts = ($low_stock_count > 0 || $expired_count > 0 || $expiring_count > 0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sales History - Pastelaria Portuguesa</title>
    <link rel="stylesheet" href="css/sales-history.css">
</head>

<body>

    <div class="headerbar">
        <h1 class="heads">History</h1>
    </div>
    <!-- SIDEBAR MENU -->
    <input type="checkbox" id="menu-toggle" hidden>
    <label class="contmenu" for="menu-toggle">
        <div class="bar1"></div>
        <div class="bar2"></div>
        <div class="bar3"></div>
    </label>
    <div class="sidebar" id="sidebar">
        <h3>Menu</h3>
        <ul>
            <li><a href="index.php">Sales Transactions</a></li>
            <li><a href="add.php">Add Products</a></li>
            <li>
                <a href="inventory.php" class="inventory-badge">
                    Inventory
                    <?php if ($show_alerts): ?>
                        <span class="badge-dot"><?= $low_stock_count + $expired_count + $expiring_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li><a href="sales_report.php">Sales Report</a></li>
            <li><a href="sales-history.php">Sales History</a></li>
        </ul>
        <div style="position: absolute; bottom: 20px; left: 20px; right: 20px;">
            <form action="login.php" method="POST" onsubmit="return confirm('Are you sure you want to logout?');">
                <button type="submit" class="logout" style="width:100%; padding:10px; background:#f44336; color:#fff; border:none; border-radius:8px; cursor:pointer;">
                    Logout
                </button>
            </form>
        </div>
    </div>
    <!-- SIDEBAR MENU -->

    <div class="history-wrap">
        <h2>Sales History</h2>

        <?php if ($res && $res->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Payment Method</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $res->fetch_assoc()):
                        $id = (int)$row['id'];
                        $date = isset($row['sale_date']) ? date('Y-m-d', strtotime($row['sale_date'])) : '-';

                        $payment = isset($row['payment_method']) ? $row['payment_method'] : (isset($row['method']) ? $row['method'] : 'Cash');

                        $total = isset($row['total']) ? number_format((float)$row['total'], 2) : '-';
                    ?>
                        <tr>
                            <td><?= $id ?></td>
                            <td><?= htmlspecialchars($date) ?></td>
                            <td><?= htmlspecialchars($payment) ?></td>
                            <td>₱<?= $total ?></td>
                            <td class="actions"><a href="receipt.php?sale_id=<?= $id ?>" target="_blank">View Receipt</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-sales">No sales found.</div>
        <?php endif; ?>
    </div>
</body>

</html>