<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h1>Thêm sản phẩm mới</h1>

    <form id="add-product-form">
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

        <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
    </form>

    <a href="/webbanhang/Product/list" class="btn btn-secondary mt-2">Quay lại danh sách sản phẩm</a>
</div>

<?php include 'app/views/shares/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Tải danh sách danh mục từ API để đổ vào thẻ <select>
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
        })
        .catch(error => console.error('Lỗi tải danh mục:', error));

    // 2. Xử lý sự kiện gửi form
    document.getElementById('add-product-form').addEventListener('submit', function(event) {
        event.preventDefault(); // Chặn việc load lại trang

        const formData = new FormData(this);
        const jsonData = {};
        
        // Chuyển đổi dữ liệu form sang object JSON
        formData.forEach((value, key) => {
            jsonData[key] = value;
        });

        // 3. Gửi dữ liệu qua API bằng phương thức POST
        fetch('/webbanhang/api/product', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(jsonData)
        })
        .then(response => response.json())
        .then(data => {
            console.log('Raw response:', data); // Log để kiểm tra dữ liệu từ server
            
            try {
                if (data.message === 'Product created successfully') {
                    alert('Thêm sản phẩm thành công!');
                    location.href = '/webbanhang/Product'; // Chuyển hướng về trang danh sách
                } else {
                    alert('Thêm sản phẩm thất bại: ' + (data.message || 'Lỗi không xác định'));
                }
            } catch (error) {
                console.error('Error parsing JSON:', error);
                alert('Lỗi: Không thể phân tích JSON từ phản hồi của máy chủ.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi kết nối với máy chủ.');
        });
    });
});
</script>