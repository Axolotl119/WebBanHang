<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">

<h2 class="mb-4">Thanh toán đơn hàng</h2>

<?php if (!empty($cart)): ?>

<?php $total = 0; ?>

<div class="row">

<div class="col-md-7">

<table class="table table-bordered table-hover">

<thead class="table-dark">
<tr>
<th>Ảnh</th>
<th>Sản phẩm</th>
<th>Giá</th>
<th>Số lượng</th>
<th>Thành tiền</th>
</tr>
</thead>

<tbody>

<?php foreach ($cart as $id => $item): ?>

<?php 
if(!is_array($item)){
    continue;
}

$price = $item['price'] ?? 0;
$quantity = $item['quantity'] ?? 0;
$image = $item['image'] ?? '';
$name = $item['name'] ?? '';

$subtotal = $price * $quantity;
$total += $subtotal;
?>

<tr>

<td width="100">
<?php if (!empty($image)): ?>
<img src="/webbanhang/<?php echo $image; ?>" style="width:80px;">
<?php endif; ?>
</td>

<td>
<?php echo htmlspecialchars($name); ?>
</td>

<td>
<?php echo number_format($price,0,',','.'); ?> VND
</td>

<td>
<?php echo $quantity; ?>
</td>

<td class="text-danger fw-bold">
<?php echo number_format($subtotal,0,',','.'); ?> VND
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<h4 class="text-end text-danger">
Tổng tiền: <?php echo number_format($total,0,',','.'); ?> VND
</h4>

</div>

<div class="col-md-5">

<div class="card">

<div class="card-header bg-primary text-white">
Thông tin khách hàng
</div>

<div class="card-body">

<form method="POST" action="/webbanhang/Product/processCheckout">

<div class="mb-3">
<label class="form-label">Tên khách hàng</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Số điện thoại</label>
<input type="text" name="phone" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Địa chỉ giao hàng</label>
<textarea name="address" class="form-control" rows="3" required></textarea>
</div>

<button type="submit" class="btn btn-success w-100">
🛒 Đặt hàng
</button>

</form>

</div>
</div>

</div>

</div>

<?php else: ?>

<div class="alert alert-warning">
Giỏ hàng của bạn đang trống.
</div>

<a href="/webbanhang/Product" class="btn btn-primary">
Quay lại mua sắm
</a>

<?php endif; ?>

</div>

<?php include 'app/views/shares/footer.php'; ?>