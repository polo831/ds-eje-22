<?php
namespace App\Controllers;
use App\Models\ProductosModel;

class ProductosController {
    private $model;

    public function __construct() {
        $this->model = new ProductosModel();
    }

    public function index() {
        $Productos = $this->model->obtenerTodos();
        $title = 'Lista de Productos';
        $css_specific = 'Productos';
        $content = '../app/Views/Productos/index.php';
        require '../app/Views/layout.php';
    }

    public function crear() {
        $title = 'Crear Productos';
        $css_specific = 'Productos';
        $content = '../app/Views/Productos/crear.php';
        require '../app/Views/layout.php';
    }

    public function guardar() {
        $this->model->agregar($_POST);
        header('Location: ' . BASE_URL . '/productos');
    }

    public function editar($id) {
        $producto = $this->model->obtenerPorId($id);
        $css_specific = 'Productos';
        $content = '../app/Views/Productos/editar.php';
        require  '../app/Views/layout.php';
    }

    public function actualizar($id) {
        $this->model->actualizar($id, $_POST);
        header('Location: ' . BASE_URL . '/Productos');
    }

    public function eliminar($id) {
        $this->model->eliminar($id);
        header('Location: ' . BASE_URL . '/Productos');
    }
}
