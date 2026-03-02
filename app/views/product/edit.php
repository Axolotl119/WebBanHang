<?php include 'app/views/shares/header.php'; ?>

<h1>Sửa sản phẩm</h1>

<form method="POST"
      action="/webbanhang/Product/update"
      enctype="multipart/form-data">

    <!-- ID -->
    <input type="hidden" name="id" value="<?= $product->id ?>">
    <input type="hidden" name="existing_image" value="<?= $product->image ?>">

    <div class="form-group">
        <label>Tên sản phẩm</label>
        <input type="text"
               name="name"
               class="form-control"
               value="<?= $product->name ?>"
               required>
    </div>

    <div class="form-group">
        <label>Mô tả</label>
        <textarea name="description"
                  class="form-control"
                  required><?= $product->description ?></textarea>
    </div>

    <div class="form-group">
        <label>Giá</label>
        <input type="number"
               name="price"
               class="form-control"
               step="0.01"
               value="<?= $product->price ?>"
               required>
    </div>

    <div class="form-group">
        <label>Danh mục</label>
        <select name="category_id"
                class="form-control"
                required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>"
                    <?= $category->id == $product->category_id ? 'selected' : '' ?>>
                    <?= $category->name ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ($product->image): ?>
        <div class="form-group">
            <label>Ảnh hiện tại:</label><br>
            <img src="/webbanhang/<?= $product->image ?>" width="120">
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label>Đổi ảnh (nếu muốn)</label>
        <input type="file"
               name="image"
               class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">
        Cập nhật
    </button>

    <a href="/webbanhang/Product"
       class="btn btn-secondary">
        Quay lại
    </a>

</form>

<?php include 'app/views/shares/footer.php'; ?>