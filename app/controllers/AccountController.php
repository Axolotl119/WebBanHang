<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        // Khởi tạo session một lần duy nhất ở đầu
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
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
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';
            $role = $_POST['role'] ?? 'user';
            $errors = [];

            // Validation cơ bản
            if (empty($username)) $errors['username'] = "Vui lòng nhập tên đăng nhập!";
            if (empty($password)) $errors['password'] = "Vui lòng nhập mật khẩu!";
            if ($password !== $confirmPassword) $errors['confirmPass'] = "Mật khẩu xác nhận không khớp!";

            // Kiểm tra tồn tại
            if ($this->accountModel->getAccountByUsername($username)) {
                $errors['account'] = "Tài khoản này đã tồn tại!";
            }

            if (count($errors) > 0) {
                include_once 'app/views/account/register.php';
            } else {
                // Gọi hàm save trong Model (Chỉ truyền username, password, role)
                $result = $this->accountModel->save($username, $password, $role);
                if ($result) {
                    header('Location: /webbanhang/account/login');
                    exit();
                } else {
                    die("Lỗi hệ thống khi đăng ký.");
                }
            }
        }
    }

    public function checkLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $account = $this->accountModel->getAccountByUsername($username);

            // Logic kiểm tra mật khẩu giống trang 72 trong sách
            if ($account && password_verify($password, $account->password)) {
                $_SESSION['username'] = $account->username;
                $_SESSION['role'] = $account->role;
                
                header('Location: /webbanhang/product');
                exit();
            } else {
                $error = "Tài khoản hoặc mật khẩu không đúng!";
                include_once 'app/views/account/login.php';
            }
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header('Location: /webbanhang/product');
        exit();
    }
}