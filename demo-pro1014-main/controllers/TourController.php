<?php
require_once "models/TourModel.php";

class TourController {

    private $tourModel;

    public function __construct() {
        $this->tourModel = new TourModel();
    }

    // Danh sách tour
    public function index() {
        $listTour = $this->tourModel->getAllTours();
        include "views/admin/tour_list.php";
    }

    // Form thêm mới
    public function create() {
        include "views/admin/tour_create.php";
    }

    // Xử lý thêm
    public function store() {
        $data = $_POST;
        $this->tourModel->insertTour($data);
        header("Location: index.php?act=tour");
    }

    // Form sửa
    public function edit() {
        $id = $_GET["id"];
        $tour = $this->tourModel->getTourById($id);
        include "views/admin/tour_edit.php";
    }

    // Xử lý cập nhật
    public function update() {
        $id = $_POST["id"];
        $data = $_POST;
        $this->tourModel->updateTour($id, $data);

        header("Location: index.php?act=tour");
    }

    // Xóa
    public function delete() {
        $id = $_GET["id"];
        $this->tourModel->deleteTour($id);
        header("Location: index.php?act=tour");
    }
}
