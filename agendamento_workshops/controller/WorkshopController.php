<?php

class WorkshopController {
    
    private $workshopService;
    private $usuarioService;

    public function __construct(WorkshopService $workshopService, UsuarioService $usuarioService) {
        $this->workshopService = $workshopService;
        $this->usuarioService = $usuarioService;
    }

    public function listar() {
        $workshops = $this->workshopService->listarTodos();
        $usuarios = $this->usuarioService->listarTodos();
        
        $template = new WorkshopTemp();
        $template->setVariable('workshops', $workshops);
        $template->setVariable('usuarios', $usuarios);
        $template->render('public/workshop/listar.php');
    }

    public function novo() {
        $template = new WorkshopTemp();
        $template->render('public/workshop/form.php');
    }

    public function editar($id) { // <-- VOLTOU A SER SIMPLES, RECEBENDO APENAS O ID
        $id = (int) $id;
        $workshop = $this->workshopService->buscarPorId($id);
        
        $template = new WorkshopTemp();
        $template->setVariable('workshop', $workshop);
        $template->render('public/workshop/form.php');
    }

    public function salvar() {
        $dados = $_POST;
        $this->workshopService->salvar($dados);
        
        header('Location: ' . BASE_URL . 'workshop/listar');
        exit();
    }

    public function excluir($id) { // <-- VOLTOU A SER SIMPLES, RECEBENDO APENAS O ID
        $id = (int) $id;
        if ($id > 0) {
            $this->workshopService->excluir($id);
        }
        
        header('Location: ' . BASE_URL . 'workshop/listar');
        exit();
    }
}
?>