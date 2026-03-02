<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        session_start(); // Đảm bảo session được khởi tạo
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    public function register() {
        include_once 'app/views/account/register.php';
    }

    public function login() {
        include_once 'app/views/account/login.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Lấy thông tin từ form
            $username = trim($_POST['username'] ?? '');
            $fullName = trim($_POST['fullname'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';
            $errors = [];

            // Kiểm tra đầu vào
            if (empty($username)) {
                $errors['username'] = "Vui lòng nhập tên đăng nhập!";
            }
            if (empty($fullName)) {
                $errors['fullname'] = "Vui lòng nhập họ tên!";
            }
            if (empty($password)) {
                $errors['password'] = "Vui lòng nhập mật khẩu!";
            }
            if ($password !== $confirmPassword) {
                $errors['confirmPass'] = "Mật khẩu và xác nhận mật khẩu không trùng khớp!";
            }

            // Kiểm tra username đã tồn tại chưa
            $account = $this->accountModel->getAccountByUsername($username);
            if ($account) {
                $errors['account'] = "Tài khoản này đã có người đăng ký!";
            }

            // Nếu có lỗi, quay lại trang đăng ký
            if (count($errors) > 0) {
                include_once 'app/views/account/register.php';
            } else {
                // Mã hóa mật khẩu
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

                // Lưu tài khoản vào cơ sở dữ liệu
                $result = $this->accountModel->save($username, $fullName, $hashedPassword);
                if ($result) {
                    header('Location: /webbanhang/account/login');
                    exit();
                } else {
                    echo "Đã xảy ra lỗi khi lưu tài khoản.";
                }
            }
        }
    }

    public function logout() {
        // Hủy session và đăng xuất người dùng
        unset($_SESSION['username']);
        unset($_SESSION['role']);
        header('Location: /webbanhang/product');
        exit();
    }

    public function checkLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Lấy thông tin từ form login
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            // Kiểm tra tài khoản trong cơ sở dữ liệu
            $account = $this->accountModel->getAccountByUsername($username);
            if ($account) {
                $hashedPassword = $account->password;

                // Kiểm tra mật khẩu
                if (password_verify($password, $hashedPassword)) {
                    // Đăng nhập thành công
                    $_SESSION['username'] = $account->username;
                    $_SESSION['role'] = $account->role; // Lưu vai trò nếu cần
                    header('Location: /webbanhang/product');
                    exit();
                } else {
                    echo "Mật khẩu không chính xác!";
                }
            } else {
                echo "Tài khoản không tồn tại!";
            }
        }
    }
}
