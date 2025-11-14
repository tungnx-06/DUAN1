<?php
require_once "controllers/TourController.php";

$act = $_GET["act"] ?? "";

$controller = new TourController();

switch ($act) {
    case "tour":
        $controller->index(); // trang quản lý tour (có nút Thêm/Sửa/Xóa)
        break;
    case "tour-create":
        $controller->create();
        break;
    case "tour-store":
        $controller->store();
        break;
    case "tour-edit":
        $controller->edit();
        break;
    case "tour-update":
        $controller->update();
        break;
    case "tour-delete":
        $controller->delete();
        break;
    default:
        include "views/home.php"; // đây là trang chủ người dùng
}
