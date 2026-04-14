<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Models/UsuarioModel.php';

class UsuarioController extends BaseController
{
    private UsuarioModel $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new UsuarioModel();
    }

    public function index(): void
    {
        $this->requireAuth();
        $usuarios = $this->model->findAll([], 'Apellidos, Nombres');
        $this->render('usuarios/index', ['usuarios' => $usuarios]);
    }

    public function ver(int $id): void
    {
        $this->requireAuth();
        $usuario = $this->model->findById($id);
        if (!$usuario) {
            $this->redirect('index.php');
        }
        $this->render('usuarios/ver', ['usuario' => $usuario]);
    }

    public function crear(): void
    {
        $this->requireAuth();
        $barrios = $this->model->getBarrios();
        $eps = $this->model->getEps();
        $this->render('usuarios/crear', ['barrios' => $barrios, 'eps' => $eps]);
    }

    public function buscar(): void
    {
        $this->requireAuth();
        $identificacion = $_GET['id'] ?? '';
        $usuario = $identificacion ? $this->model->findByIdentificacion($identificacion) : null;
        $barrios = $this->model->getBarrios();
        $eps = $this->model->getEps();
        $this->render('usuarios/buscar', [
            'usuario' => $usuario,
            'barrios' => $barrios,
            'eps' => $eps,
            'identificacion' => $identificacion
        ]);
    }
}
