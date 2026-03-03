<?php

class UserController extends Controller {

    /**
     * Show registration form / handle registration
     */
    public function register() {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Validation
            if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
                $error = 'All fields are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } elseif ($password !== $confirmPassword) {
                $error = 'Passwords do not match.';
            } else {
                $userModel = $this->model('User');

                // Check if email already exists
                if ($userModel->findByEmail($email)) {
                    $error = 'This email is already registered.';
                } else {
                    if ($userModel->register($username, $email, $password)) {
                        $success = 'Registration successful! You can now login.';
                    } else {
                        $error = 'Something went wrong. Please try again.';
                    }
                }
            }
        }

        $this->view('users/register', [
            'error' => $error,
            'success' => $success,
            'title' => 'Register'
        ]);
    }

    /**
     * Show login form / handle login
     */
    public function login() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'All fields are required.';
            } else {
                $userModel = $this->model('User');
                $user = $userModel->login($email, $password);

                if ($user) {
                    // Set session variables
                    $_SESSION['user_id'] = $user->id;
                    $_SESSION['user_name'] = $user->username;
                    $_SESSION['user_email'] = $user->email;

                    $this->redirect('student/index');
                    return;
                } else {
                    $error = 'Invalid email or password.';
                }
            }
        }

        $this->view('users/login', [
            'error' => $error,
            'title' => 'Login'
        ]);
    }

    /**
     * Logout
     */
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . 'user/login');
        exit;
    }
}
