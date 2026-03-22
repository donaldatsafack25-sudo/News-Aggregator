<?php
// views/logout.php
session_unset();
session_destroy();
header("Location: /login");
exit;
