<?php
// log the user out, then go home
require 'includes/auth.php';
session_destroy();
header('Location: index.php');
exit;
