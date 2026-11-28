<?php
class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        // ធានាថា Session ត្រូវបានបើកជានិច្ច
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = $this->model('User');
    }

    // --- LOGIN METHOD (STANDARDIZED) ---
    public function login()
    {
        // បើមាន Session រួចហើយ ឱ្យរត់ទៅកាន់ Admin Dashboard ភ្លាម
        // if (isset($_SESSION['user_id'])) {
        //     header('Location: ' . URLROOT . '/admin/dashboard');
        //     exit();
        // }

        $data = [
            'username' => '',
            'password' => '',
            'error' => ''
        ];

        // Login (POST Request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data['username'] = isset($_POST['username']) ? trim($_POST['username']) : '';
            $data['password'] = isset($_POST['password']) ? trim($_POST['password']) : '';

           
            if (empty($data['username']) || empty($data['password'])) {
                $data['error'] = class_exists('Language') ? Language::get('login_error_empty_fields') : 'សូមបំពេញគ្រប់ប្រអប់';
            } else {
                // ផ្ទៀងផ្ទាត់ជាមួយ Database តាមរយៈ Model
                $loggedInUser = $this->userModel->login($data['username'], $data['password']);

                if ($loggedInUser) {
                    // Create Session
                    $this->createUserSession($loggedInUser);
                    header('Location: ' . URLROOT . '/admin/dashboard');
                    exit();
                } else {
                    $data['error'] = class_exists('Language') ? Language::get('login_error_message') : 'ឈ្មោះអ្នកប្រើប្រាស់ ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ!';
                }
            }
        }

        // Show Page Login 
        $this->view('auth/login', $data);
    }

   
    public function attemptLogin()
    {
        $this->login();
    }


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
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'full_name' => isset($_POST['full_name']) ? trim($_POST['full_name']) : '',
                'username' => isset($_POST['username']) ? trim($_POST['username']) : '',
                'email' => isset($_POST['email']) ? trim($_POST['email']) : '',
                'password' => isset($_POST['password']) ? trim($_POST['password']) : '',
                'confirm_password' => isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '',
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
            } elseif ($data['password'] !== $data['confirm_password']) {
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
                    if (function_exists('flash')) {
                        flash('register_success', 'You have registered successfully! Please login.');
                    }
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
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

     
        if (is_object($user)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['user_role'] = isset($user->role) ? $user->role : 'editor';
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = isset($user['role']) ? $user['role'] : 'editor';
        }
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['user_role']);
        session_destroy();
        header('Location: ' . URLROOT . '/auth/login');
        exit();
    }
}