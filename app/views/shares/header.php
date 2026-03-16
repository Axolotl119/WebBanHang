<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>

    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .product-image {
            max-width: 100px;
            height: auto;
        }
    </style>
</head>
<body>

<?php require_once 'app/helpers/SessionHelper.php'; ?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="/webbanhang/Product">Quản lý sản phẩm</a>

    <button class="navbar-toggler" type="button" data-toggle="collapse"
            data-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Product">Danh sách sản phẩm</a>
            </li>

            <?php if (SessionHelper::isAdmin()): ?>
            <li class="nav-item">
                <a class="nav-link" href="/webbanhang/Product/add">Thêm sản phẩm</a>
            </li>
            <?php endif; ?>
        </ul>
        
        <ul class="navbar-nav">
            <?php if (SessionHelper::isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link text-primary" href="#">
                        Chào, <?php echo htmlspecialchars($_SESSION['username']); ?> 
                        (<?php echo SessionHelper::getRole(); ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-danger btn-sm ml-2" href="/webbanhang/account/logout">Đăng xuất</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="/webbanhang/account/login">Đăng nhập</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/webbanhang/account/register">Đăng ký</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<div class="container mt-4">