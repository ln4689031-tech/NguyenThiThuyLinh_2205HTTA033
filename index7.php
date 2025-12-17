
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Shop Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- HEADER -->
    <div class="header">🛒 SHOP ONLINE</div>

    <!-- MENU -->
    <div class="nav">
        <a href="index.php?page=home">Trang chủ</a> |
        <a href="index.php?page=products">Sản phẩm</a> |
        <a href="index.php?page=cart">Giỏ hàng</a> |
        <a href="index.php?page=checkout">Thanh toán</a>
    </div>

    <!-- NỘI DUNG -->
    <div class="container">
        <div class="content">
            <?php if ($page == 'home'): ?>
                <h2>Chào mừng đến với Shop Online</h2>
                <p>Trang web bán hàng demo bằng PHP.</p>

            <?php elseif ($page == 'products'): ?>
                <h2>Sản phẩm</h2>
                <ul>
                    <?php foreach ($products as $id => $p): ?>
                        <li>
                            <strong><?= $p["name"] ?></strong> - <?= number_format($p["price"]) ?> VND
                            <a href="index.php?action=add&id=<?= $id ?>">[Mua]</a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php elseif ($page == 'cart'): ?>
                <h2>Giỏ hàng</h2>
                <table border="1" cellpadding="10">
                    <tr><th>Sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Tổng</th><th></th></tr>
                    <?php 
                    $total = 0;
                    if (!empty($_SESSION['cart'])):
                        foreach ($_SESSION['cart'] as $id => $qty):
                            $p = $products[$id];
                            $sum = $p['price'] * $qty;
                            $total += $sum;
                    ?>
                    <tr>
                        <td><?= $p['name'] ?></td>
                        <td><?= $qty ?></td>
                        <td><?= number_format($p['price']) ?></td>
                        <td><?= number_format($sum) ?></td>
                        <td><a href="index.php?action=remove&id=<?= $id ?>">Xóa</a></td>
                    </tr>
<?php endforeach; ?>
                    <tr><td colspan="3"><strong>Tổng cộng</strong></td><td colspan="2"><?= number_format($total) ?> VND</td></tr>
                    <?php else: ?>
                    <tr><td colspan="5">Giỏ hàng trống</td></tr>
                    <?php endif; ?>
                </table>

            <?php elseif ($page == 'checkout'): ?>
                <h2>Thanh toán</h2>
                <?php if (empty($_SESSION['cart'])): ?>
                    <p>Giỏ hàng trống! <a href="index.php?page=products">Quay lại mua hàng</a></p>
                <?php else: ?>
                    <form method="post" action="">
                        <p>Họ tên: <input type="text" name="name" required></p>
                        <p>Địa chỉ: <input type="text" name="address" required></p>
                        <p>Số điện thoại: <input type="text" name="phone" required></p>
                        <button type="submit" name="order">Đặt hàng</button>
                    </form>
                    <?php
                    if (isset($_POST['order'])) {
                        echo "<h3>Đặt hàng thành công!</h3>";
                        echo "<p>Cảm ơn " . htmlspecialchars($_POST['name']) . " đã mua hàng.</p>";
                        unset($_SESSION['cart']);
                    }
                    ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">© 2025 Shop Online</div>
</body>
</html>