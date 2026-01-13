<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "SESSION KOSONG";
} else {
    echo "SESSION TERISI: ".$_SESSION['user_id'];
}
?>
