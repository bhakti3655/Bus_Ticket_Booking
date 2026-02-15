<?php
// makehash.php
$new = 'admin123';        
echo password_hash($new, PASSWORD_BCRYPT);
?>