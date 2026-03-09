<?php include 'app/views/shares/header.php'; ?>

<h1>Giỏ hàng</h1>

<?php if (!empty($cart)): ?>

<ul class="list-group">

<?php $total = 0; ?>

<?php foreach ($cart as $id => $item): ?>

<?php
$name = isset($item['name']) ? $item['name'] : '';
$price = isset($item['price']) ? $item['price'] : 0;
$image = isset($item['image']) ? $item['image'] : '';
$quantity = isset($item['quantity']) ? $item['quantity'] : 0;

$subtotal = $price * $quantity;
$total += $subtotal;
?>

<li class="list-group-item">

<h4>
<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
</h4>

<?php if (!empty($image)): ?>
<img src="/webbanhang/<?php echo htmlspecialchars($image); ?>" 
style="max-width:100px;">
<?php endif; ?>

<p>
Giá: <?php echo number_format($price); ?> VND
</p>

<p>
Số lượng:

<a href="/webbanhang/Product/decrease/<?php echo $id; ?>" 
class="btn btn-sm btn-danger">-</a>

<span class="mx-2"><?php echo $item['quantity']; ?></span>

<a href="/webbanhang/Product/increase/<?php echo $id; ?>" 
class="btn btn-sm btn-success">+</a>
</p>

<p>
Thành tiền:
<strong><?php echo number_format($subtotal); ?> VND</strong>
</p>

</li>

<?php endforeach; ?>

</ul>

<hr>

<h3>
Tổng tiền: <?php echo number_format($total); ?> VND
</h3>

<?php else: ?>

<p>Giỏ hàng của bạn đang trống.</p>

<?php endif; ?>

<br>

<a href="/webbanhang/Product" class="btn btn-secondary">
Tiếp tục mua sắm
</a>

<a href="/webbanhang/Product/checkout" class="btn btn-success">
Thanh toán
</a>

<?php include 'app/views/shares/footer.php'; ?>