<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Models/RemisionModel.php';

class RemisionController extends BaseController
{
    private RemisionModel $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new RemisionModel();
    }

    public function index(): void
    {
        $this->requireAuth();
        $remisiones = $this->model->findAll([], 'Id DESC', 100);
        $this->render('remisiones/index', ['remisiones' => $remisiones]);
    }

    public function buscar(): void
    {
        $this->requireAuth();
        $termino = $_GET['q'] ?? '';
        $remisiones = $termino ? $this->model->search($termino) : [];
        $this->render('remisiones/buscar', ['remisiones' => $remisiones, 'termino' => $termino]);
    }

    public function ver(int $id): void
    {
        $this->requireAuth();
        $remision = $this->model->findById($id);
        if (!$remision) {
            $this->redirect('buscar.php');
        }
        $this->render('remisiones/ver', ['remision' => $remision]);
    }

    public function crear(): void
    {
        $this->requireAuth();
        $this->render('remisiones/crear');
    }

    public function guardar(): void
    {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('crear.php');
        }

        $data = $_POST;
        $data['Fecha_digitacion'] = date('Y-m-d');
        
        $id = $this->model->create($data);
        $this->redirect("ver.php?id={$id}");
    }

    public function estadisticas(): void
    {
        $this->requireAuth();
        $stats = $this->model->getEstadisticas();
        $total = $this->model->count();
        $this->render('remisiones/estadisticas', ['stats' => $stats, 'total' => $total]);
    }
}
