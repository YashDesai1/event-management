<?php
require_once 'config.php';

$users = [
    ['email' => 'user@gmail.com', 'pass' => 'user@123'],
    ['email' => 'admin@gmail.com', 'pass' => 'admin@123']
];

foreach ($users as $u) {
    $email = $u['email'];
    $hash = password_hash($u['pass'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("SELECT id FROM login WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $update = $pdo->prepare("UPDATE login SET password = ? WHERE email = ?");
        $update->execute([$hash, $email]);
        echo "Updated $email\n";
    } else {
        $insert = $pdo->prepare("INSERT INTO login (email, password) VALUES (?, ?)");
        $insert->execute([$email, $hash]);
        echo "Inserted $email\n";
    }
}
?>
