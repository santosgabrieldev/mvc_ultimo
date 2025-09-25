<?php

class UsuarioController {

    private $usuarioService;

    public function __construct(UsuarioService $service) {
        $this->usuarioService = $service;
    }

    public function listar($param = null) {
        $usuarios = $this->usuarioService->listarTodos();

        $template = new WorkshopTemp();
        $template->setVariable('usuarios', $usuarios);
        $template->render('public/usuario/listar.php');
    }

    public function novo($param = null) {
        $template = new WorkshopTemp();
        $template->render('public/usuario/form.php');
    }

    public function editar($id) {
        $usuario = $this->usuarioService->buscarPorId($id);

        $template = new WorkshopTemp();
        $template->setVariable('usuario', $usuario);
        $template->render('public/usuario/form.php');
    }

    public function salvar($param = null) {
        $dados = $_POST;
        $this->usuarioService->salvar($dados);

        // Redireciona para a lista de usuários
        header('Location: ' . BASE_URL . 'usuario/listar');
        exit();
    }

    public function excluir($id) {
        $this->usuarioService->excluir($id);

        // Redireciona para a lista de usuários
        header('Location: ' . BASE_URL . 'usuario/listar');
        exit();
    }
}
?>