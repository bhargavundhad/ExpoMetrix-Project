<?php
session_start();

if (isset($_SESSION['vendor_id'])) {
    echo json_encode([
        "success" => true,
        "vendor_id" => $_SESSION['vendor_id']
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Not logged in"
    ]);
}
?>
