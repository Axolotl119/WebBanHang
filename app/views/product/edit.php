<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h1>Sửa sản phẩm</h1>
    <form id="edit-product-form">
        <input type="hidden" id="id" name="id">

        <div class="form-group">
            <label for="name">Tên sản phẩm:</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="description">Mô tả:</label>
            <textarea id="description" name="description" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <label for="price">Giá:</label>
            <input type="number" id="price" name="price" class="form-control" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="category_id">Danh mục:</label>
            <select id="category_id" name="category_id" class="form-control" required>
                </select>
        </div>

        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
    </form>

    <a href="/webbanhang/Product/list" class="btn btn-secondary mt-2">Quay lại danh sách sản phẩm</a>
</div>

<?php include 'app/views/shares/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Lấy ID sản phẩm từ biến PHP truyền sang (hoặc từ URL)
    const productId = <?= $id ?>; 

    // 1. Tải dữ liệu sản phẩm hiện tại từ API
    fetch(`/webbanhang/api/product/${productId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('id').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('price').value = data.price;
            document.getElementById('category_id').value = data.category_id;
        })
        .catch(error => console.error('Lỗi khi lấy dữ liệu sản phẩm:', error));

    // 2. Tải danh sách danh mục từ API
    fetch('/webbanhang/api/category')
        .then(response => response.json())
        .then(data => {
            const categorySelect = document.getElementById('category_id');
            data.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                categorySelect.appendChild(option);
            });
        });

    // 3. Xử lý sự kiện cập nhật (Submit Form)
    document.getElementById('edit-product-form').addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(this);
        const jsonData = {};
        formData.forEach((value, key) => {
            jsonData[key] = value;
        });

        // Gửi yêu cầu PUT tới API
        fetch(`/webbanhang/api/product/${jsonData.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(jsonData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.message === 'Product updated successfully') {
                alert('Cập nhật sản phẩm thành công!');
                location.href = '/webbanhang/Product';
            } else {
                alert('Cập nhật sản phẩm thất bại!');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi kết nối máy chủ.');
        });
    });
});
</script>