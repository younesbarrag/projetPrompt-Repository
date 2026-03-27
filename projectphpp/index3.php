<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashbord.php");
    } else {
        header("Location: projectphpp/dashborddev.php");
    }
} else {
    header("Location: authr/Llogin3.php");
}
exit; 
