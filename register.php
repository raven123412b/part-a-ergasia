<?php

require_once __DIR__ . '/app/user_model.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: authentication.php', true, 303);
    exit;
}

$username = trim((string) filter_input(INPUT_POST, 'username'));
$email = strtolower(trim((string) filter_input(INPUT_POST, 'email')));
$password = (string) filter_input(INPUT_POST, 'password');
$passwordConfirmation = (string) filter_input(INPUT_POST, 'password_confirmation');

$requestedRole = (string) filter_input(INPUT_POST, 'role');
$registrationCode = trim((string) filter_input(INPUT_POST, 'registrationCode'));
$roles = [
    'member' => ['name' => 'Member', 'code' => 'MEMB2026'],
    'librarian' => ['name' => 'Librarian', 'code' => 'LIBR2026'],
];
$role = $roles[$requestedRole] ?? null;

$status = 'invalid-registration';

if ($role === null || !hash_equals($role['code'], $registrationCode)) {
    $status = 'invalid-registration-code';
} elseif (
    strlen($password) > 72 ||
    preg_match('/\A(?=.*\p{Nd})(?=.*[\p{P}\p{S}])[^\x00\r\n\x{2028}\x{2029}]{9,72}\z/u', $password) !== 1
) {
    $status = 'invalid-password';
} elseif ($password !== $passwordConfirmation) {
    $status = 'password-mismatch';
} elseif ($username !== '' && mb_strlen($username) <= 50 &&
    strlen($email) <= 255 && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    try {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $status = insert_user($username, $email, $passwordHash, $role['name']) ? 'registered' : 'registration-error';
    } catch (PDOException $exception) {
        if (($exception->errorInfo[1] ?? null) === 1062) {
            $status = 'duplicate';
        } else {
            error_log($exception->getMessage());
            $status = 'registration-error';
        }
    }
}

$fragment = $status === 'registered' ? '#signIn' : '#signUp';
header('Location: authentication.php?status=' . $status . $fragment, true, 303);
exit;
