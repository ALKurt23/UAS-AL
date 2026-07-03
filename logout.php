<?php
session_start();
session_unset();
session_destroy();

header("Location: /UAS-AL/views/auth/login.php"); // sesuaikan folder kamu
exit;