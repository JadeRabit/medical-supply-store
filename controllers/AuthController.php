<?php
class AuthController {
    private $otpStore = [];

    public function login() {
        if (isset($_SESSION['user'])) redirect('/');
        render('login', ['error' => null, 'success' => null, 'redirect' => $_GET['redirect'] ?? '', 'whatsapp_phone' => null, 'is_new' => false]);
    }

    public function loginPost() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $redirect = $_POST['redirect'] ?? '';
        $user = db()->prepare('SELECT * FROM users WHERE email = ?')->get($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
            if ($user['role'] === 'admin') redirect('/admin');
            redirect($redirect ?: '/');
        }
        render('login', ['error' => 'Invalid email or password', 'success' => null, 'redirect' => $redirect, 'whatsapp_phone' => null, 'is_new' => false]);
    }

    public function register() {
        if (isset($_SESSION['user'])) redirect('/');
        render('register', ['error' => null]);
    }

    public function registerPost() {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $phone = $_POST['phone'] ?? '';
        if (!$name || !$email || !$password) {
            render('register', ['error' => 'All fields are required']);
            return;
        }
        $existing = db()->prepare('SELECT id FROM users WHERE email = ?')->get($email);
        if ($existing) {
            render('register', ['error' => 'Email already registered']);
            return;
        }
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        db()->prepare('INSERT INTO users (name, email, password, phone) VALUES (?,?,?,?)')->run($name, $email, $hashed, $phone ?: null);
        $user = db()->prepare('SELECT * FROM users WHERE email = ?')->get($email);
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
        redirect('/');
    }

    public function logout() {
        session_destroy();
        redirect('/');
    }

    public function google() {
        $this->socialLogin('demo.google@medisupply.com', 'Demo Google User', 'Google', $_GET['redirect'] ?? '');
    }

    public function googleCallback() {
        $this->socialLogin('demo.google@medisupply.com', 'Demo Google User', 'Google', $_GET['state'] ?? '');
    }

    public function facebook() {
        $this->socialLogin('demo.facebook@medisupply.com', 'Demo Facebook User', 'Facebook', $_GET['redirect'] ?? '');
    }

    public function facebookCallback() {
        $this->socialLogin('demo.facebook@medisupply.com', 'Demo Facebook User', 'Facebook', $_GET['state'] ?? '');
    }

    private function socialLogin($email, $name, $provider, $redirect) {
        $user = db()->prepare('SELECT * FROM users WHERE email = ?')->get($email);
        if (!$user) {
            $pass = password_hash(bin2hex(random_bytes(18)), PASSWORD_BCRYPT);
            db()->prepare('INSERT INTO users (name, email, password) VALUES (?,?,?)')->run($name, $email, $pass);
            $user = db()->prepare('SELECT * FROM users WHERE email = ?')->get($email);
        }
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
        redirect($redirect ?: '/');
    }

    public function whatsappSendCode() {
        $phone = $_POST['phone'] ?? '';
        $redirect = $_POST['redirect'] ?? '';
        if (!$phone || !preg_match('/^\+?[\d\s\-()]{7,20}$/', $phone)) {
            render('login', ['error' => 'Please enter a valid phone number', 'success' => null, 'redirect' => $redirect, 'whatsapp_phone' => null, 'is_new' => false]);
            return;
        }
        if (isset($this->otpStore[$phone])) unset($this->otpStore[$phone]);
        $code = random_int(100000, 999999);
        $this->otpStore[$phone] = ['code' => $code, 'expires' => time() + 300];
        error_log("[WhatsApp OTP] $phone: $code");
        $existing = db()->prepare('SELECT * FROM users WHERE phone = ?')->get($phone);
        render('login', [
            'error' => null,
            'success' => "Verification code sent" . ($existing ? '' : '. New account will be created after verification.'),
            'redirect' => $redirect,
            'whatsapp_phone' => $phone,
            'is_new' => $existing ? false : true
        ]);
    }

    public function whatsappVerify() {
        $phone = $_POST['phone'] ?? '';
        $code = $_POST['code'] ?? '';
        $redirect = $_POST['redirect'] ?? '';
        $name = $_POST['name'] ?? '';
        if (!$phone || !$code) {
            render('login', ['error' => 'Phone number and code are required', 'success' => null, 'redirect' => $redirect, 'whatsapp_phone' => null, 'is_new' => false]);
            return;
        }
        $stored = $this->otpStore[$phone] ?? null;
        if (!$stored || intval($stored['code']) !== intval($code) || time() > $stored['expires']) {
            render('login', ['error' => 'Invalid or expired code. Please try again.', 'success' => null, 'redirect' => $redirect, 'whatsapp_phone' => null, 'is_new' => false]);
            return;
        }
        unset($this->otpStore[$phone]);

        $user = db()->prepare('SELECT * FROM users WHERE phone = ?')->get($phone);
        if (!$user) {
            $displayName = $name ?: 'WhatsApp User';
            $tempEmail = 'wa_' . preg_replace('/\D/', '', $phone) . '@medisupply.com';
            $tempPass = password_hash(bin2hex(random_bytes(18)), PASSWORD_BCRYPT);
            db()->prepare('INSERT INTO users (name, email, password, phone) VALUES (?,?,?,?)')->run($displayName, $tempEmail, $tempPass, $phone);
            $user = db()->prepare('SELECT * FROM users WHERE phone = ?')->get($phone);
        }
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
        redirect($redirect ?: '/');
    }
}
