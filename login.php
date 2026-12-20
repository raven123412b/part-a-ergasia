<?php
require_once __DIR__ . '/app/auth.php';
require_once __DIR__ . '/app/user_model.php';

start_app_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) filter_input(INPUT_POST, 'email')));
    $password = (string) filter_input(INPUT_POST, 'password');
    $status = 'invalid-login';

    if (strlen($email) <= 255 && filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $password !== '' && strlen($password) <= 72 && !str_contains($password, "\0")) {
        try {
            $user = find_user_by_email($email);

            if ($user && password_verify($password, $user['Password_Hash'])) {
                if (session_regenerate_id(true)) {
                    $_SESSION = [
                        'user_id' => (int) $user['User_ID'],
                        'username' => $user['Username'],
                        'role_id' => (int) $user['Role_ID'],
                        'role_name' => $user['Role_Name'],
                    ];
                    header('Location: dashboard.php', true, 303);
                    exit;
                }
                $status = 'login-error';
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $status = 'login-error';
        }
    }

    header('Location: authentication.php?status=' . $status, true, 303);
    exit;
}

require_user();
header('Location: dashboard.php', true, 303);
exit;
