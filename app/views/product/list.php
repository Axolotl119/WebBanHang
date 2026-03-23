<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4">Danh sách sản phẩm</h2>

    <?php if (SessionHelper::isAdmin()): ?>
        <a href="/webbanhang/Product/add" class="btn btn-success mb-3">+ Thêm sản phẩm mới</a>
    <?php endif; ?>

    <ul class="list-group" id="product-list">
        </ul>
</div>

<?php include 'app/views/shares/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Gọi API để lấy danh sách sản phẩm
    fetch('/webbanhang/api/product')
        .then(response => response.json())
        .then(data => {
            const productList = document.getElementById('product-list');
            
            data.forEach(product => {
                // 2. Tạo phần tử li cho mỗi sản phẩm
                const productItem = document.createElement('li');
                productItem.className = 'list-group-item mb-3 shadow-sm';
                
                // 3. Đổ dữ liệu vào template (Theo đúng mẫu trong ảnh 95)
                productItem.innerHTML = `
                    <h2>
                        <a href="/webbanhang/Product/show/${product.id}">${product.name}</a>
                    </h2>
                    <p>${product.description}</p>
                    <p>Giá: ${new Intl.NumberFormat('vi-VN').format(product.price)} VND</p>
                    <p>Danh mục: ${product.category_name ?? 'N/A'}</p>
                    
                    <div class="mt-2">
                        <a href="/webbanhang/Product/edit/${product.id}" class="btn btn-warning btn-sm">Sửa</a>
                        <button class="btn btn-danger btn-sm" onclick="deleteProduct(${product.id})">Xóa</button>
                    </div>
                `;
                productList.appendChild(productItem);
            });
        })
        .catch(error => console.error('Lỗi khi tải dữ liệu:', error));
});

// Hàm xóa sản phẩm sử dụng API DELETE
function deleteProduct(id) {
    if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
        fetch(`/webbanhang/api/product/${id}`, {
            method: 'DELETE'
        })
        .then(response => response.json())
        .then(data => {
            // Kiểm tra tin nhắn trả về từ API (Khớp với Controller API)
            if (data.message === 'Product deleted successfully') {
                alert('Xóa thành công!');
                location.reload(); // Tải lại trang để cập nhật danh sách
            } else {
                alert('Xóa sản phẩm thất bại: ' + (data.message || 'Lỗi không xác định'));
            }
        })
        .catch(error => {
            console.error('Lỗi:', error);
            alert('Có lỗi xảy ra khi kết nối với máy chủ.');
        });
    }
}
</script>