<?php
class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User');
    }

    // --- LOGIN METHODS ---
    public function login()
    {
        $data = ['username' => '', 'password' => '', 'error' => ''];
        $this->view('auth/login', $data);
    }

    public function attemptLogin()
    {
        if (isLoggedIn()) {
            header('Location: ' . URLROOT . '/admin/dashboard');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'username' => trim($_POST['username']),
                'password' => trim($_POST['password']),
                'error' => ''
            ];
            if (empty($data['username']) || empty($data['password'])) {
                $data['error'] = Language::get('login_error_empty_fields');
                $this->view('auth/login', $data);
                return;
            }
            $loggedInUser = $this->userModel->login($data['username'], $data['password']);
            if ($loggedInUser) {
                $this->createUserSession($loggedInUser);
                header('Location: ' . URLROOT . '/admin/dashboard');
                exit();
            } else {
                $data['error'] = Language::get('login_error_message');
                $this->view('auth/login', $data);
            }
        } else {
            header('Location: ' . URLROOT . '/auth/login');
            exit();
        }
    }

    // --- REGISTER METHODS ---
    public function register()
    {
        $data = [
            'full_name' => '',
            'username' => '',
            'email' => '',
            'password' => '',
            'confirm_password' => '',
            'errors' => []
        ];
        $this->view('auth/register', $data);
    }

    public function attemptRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'full_name' => trim($_POST['full_name']),
                'username' => trim($_POST['username']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'errors' => []
            ];
            // Validation
            if (empty($data['full_name'])) {
                $data['errors']['full_name'] = 'Please enter your full name.';
            }
            if (empty($data['username'])) {
                $data['errors']['username'] = 'Please enter a username.';
            }
            if (empty($data['email'])) {
                $data['errors']['email'] = 'Please enter your email.';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $data['errors']['email'] = 'Please enter a valid email.';
            }
            if (empty($data['password'])) {
                $data['errors']['password'] = 'Please enter a password.';
            } elseif (strlen($data['password']) < 6) {
                $data['errors']['password'] = 'Password must be at least 6 characters.';
            }
            if (empty($data['confirm_password'])) {
                $data['errors']['confirm_password'] = 'Please confirm your password.';
            } elseif ($data['password'] != $data['confirm_password']) {
                $data['errors']['confirm_password'] = 'Passwords do not match.';
            }
            if (empty($data['errors']['username']) && $this->userModel->findUserByUsername($data['username'])) {
                $data['errors']['username'] = 'Username is already taken.';
            }
            if (empty($data['errors']['email']) && $this->userModel->findUserByEmail($data['email'])) {
                $data['errors']['email'] = 'Email is already registered.';
            }
            if (empty($data['errors'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                if ($this->userModel->register($data)) {
                    flash('register_success', 'You have registered successfully! Please login.');
                    header('Location: ' . URLROOT . '/auth/login');
                    exit();
                } else {
                    die('Something went wrong during registration.');
                }
            } else {
                $this->view('auth/register', $data);
            }
        } else {
            header('Location: ' . URLROOT . '/auth/register');
            exit();
        }
    }

    // --- SESSION & LOGOUT ---
    public function createUserSession($user)
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
    }

    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['user_role']);
        session_destroy();
        header('Location: ' . URLROOT . '/auth/login');
        exit();
    }
}
