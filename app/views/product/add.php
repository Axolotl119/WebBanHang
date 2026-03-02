<?php include 'app/views/shares/header.php'; ?>

<h1>Thêm sản phẩm mới</h1>

<form method="POST"
      action="/webbanhang/Product/save"
      enctype="multipart/form-data">

    <div class="form-group">
        <label>Tên sản phẩm:</label>
        <input type="text"
               name="name"
               class="form-control"
               required>
    </div>

    <div class="form-group">
        <label>Mô tả:</label>
        <textarea name="description"
                  class="form-control"
                  required></textarea>
    </div>

    <div class="form-group">
        <label>Giá:</label>
        <input type="number"
               name="price"
               class="form-control"
               step="0.01"
               required>
    </div>

    <div class="form-group">
        <label>Danh mục:</label>
        <select name="category_id"
                class="form-control"
                required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>">
                    <?= $category->name ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Hình ảnh sản phẩm:</label>
        <input type="file"
               name="image"
               class="form-control"
               accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">
        Thêm sản phẩm
    </button>

</form>

<a href="/webbanhang/Product"
   class="btn btn-secondary mt-2">
   Quay lại danh sách sản phẩm
</a>

<?php include 'app/views/shares/footer.php'; ?>