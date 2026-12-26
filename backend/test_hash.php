<?php
$hash = password_hash('password123', PASSWORD_DEFAULT);
echo "Hash: $hash\n";
echo "Verify: " . (password_verify('password123', $hash) ? 'OK' : 'FAIL') . "\n";
?>
