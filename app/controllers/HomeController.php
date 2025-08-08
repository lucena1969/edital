<?php
class HomeController {
    public function index() {
        $viewPath = '../app/views/home.php';
        include '../app/views/layout/main.php';
    }
}
