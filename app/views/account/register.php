<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Đăng ký tài khoản</h3>
                </div>
                <div class="card-body p-5">
                    
                    <?php if (isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo $err; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form class="user" action="/webbanhang/account/save" method="post">
                        <div class="form-group row mb-3">
                            <div class="col-sm-6">
                                <label>Tên đăng nhập</label>
                                <input type="text" class="form-control" 
                                    name="username" placeholder="Nhập username" required>
                            </div>
                            <div class="col-sm-6">
                                <label>Họ tên</label>
                                <input type="text" class="form-control" 
                                    name="fullname" placeholder="Nhập họ tên">
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <div class="col-sm-6">
                                <label>Mật khẩu</label>
                                <input type="password" class="form-control" 
                                    name="password" placeholder="Mật khẩu" required>
                            </div>
                            <div class="col-sm-6">
                                <label>Xác nhận mật khẩu</label>
                                <input type="password" class="form-control" 
                                    name="confirmpassword" placeholder="Nhập lại mật khẩu" required>
                            </div>
                        </div>

                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary px-5">
                                Đăng ký ngay
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a class="small" href="/webbanhang/account/login">Đã có tài khoản? Đăng nhập!</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>