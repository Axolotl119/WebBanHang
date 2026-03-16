<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">

    <h2 class="mb-4">Danh sách sản phẩm</h2>

    <?php if (SessionHelper::isAdmin()): ?>
        <a href="/webbanhang/Product/add" class="btn btn-success mb-3">
            + Thêm sản phẩm mới
        </a>
    <?php endif; ?>

    <div class="row">

        <?php foreach ($products as $product): ?>

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow">

                    <?php if (!empty($product->image)): ?>
                        <img src="/webbanhang/<?php echo $product->image; ?>" 
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    <?php endif; ?>

                    <div class="card-body">

                        <h5 class="card-title">
                            <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-dark text-decoration-none">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h5>

                        <p class="card-text text-truncate">
                            <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p class="text-danger fw-bold">
                            <?php echo number_format($product->price, 0, ',', '.'); ?> VND
                        </p>

                    </div>

                    <div class="card-footer">
                        <div class="d-flex gap-2 flex-wrap justify-content-center">
                            
                            <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>" 
                               class="btn btn-primary btn-sm">
                                🛒 Thêm vào giỏ
                            </a>

                            <?php if (SessionHelper::isAdmin()): ?>
                                <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" 
                                   class="btn btn-warning btn-sm">
                                   Sửa
                                </a>

                                <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                   Xóa
                                </a>
                            <?php endif; ?>
                            
                        </div>
                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'app/views/shares/footer.php'; ?>