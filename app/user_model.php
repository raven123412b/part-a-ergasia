<?php
require_once __DIR__ . '/database.php';

function find_user_by_email(string $email): array|false
{
    $db = get_db_connection();
    $statement = $db->prepare(
        'SELECT u.User_ID, u.Username, u.Password_Hash, u.Role_ID, r.Role_Name
         FROM users u JOIN roles r ON r.Role_ID = u.Role_ID
         WHERE u.Email = :email'
    );
    $statement->execute(['email' => $email]);

    return $statement->fetch();
}

function insert_user(string $username, string $email, string $passwordHash, string $roleName): bool
{
    $db = get_db_connection();
    $statement = $db->prepare(
        "INSERT INTO users (Username, Email, Password_Hash, Role_ID)
         SELECT :username, :email, :password_hash, Role_ID FROM roles WHERE Role_Name = :role_name"
    );
    $statement->execute([
        'username' => $username,
        'email' => $email,
        'password_hash' => $passwordHash,
        'role_name' => $roleName,
    ]);

    return $statement->rowCount() === 1;
}
