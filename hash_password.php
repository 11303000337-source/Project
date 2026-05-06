<?php
$hash = password_hash('password', PASSWORD_BCRYPT, ['cost' => 12]);
echo "Hashed password: " . $hash . "\n";
