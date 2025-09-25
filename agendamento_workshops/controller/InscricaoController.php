<?php
class InscricaoController {
    
    private $inscricaoService;
    private $workshopService;
    private $usuarioService;

    public function __construct(InscricaoService $iService, WorkshopService $wService, UsuarioService $uService) {
        $this->inscricaoService = $iService;
        $this->workshopService = $wService;
        $this->usuarioService = $uService;
    }

    public function listarPorWorkshop($workshopId) {
        // Busca a lista de inscrições existentes
        $inscricoes = $this->inscricaoService->listarPorWorkshop($workshopId);
        
        // Busca os dados do workshop (para o título)
        $workshop = $this->workshopService->buscarPorId($workshopId);
    
        // Busca TODOS os usuários para popular a nossa lista suspensa
        $usuariosDisponiveis = $this->usuarioService->listarTodos();
    
        // Chama o template para renderizar a view (o código abaixo não será executado por causa do die())
        $template = new WorkshopTemp();
        $template->setVariable('inscricoes', $inscricoes);
        $template->setVariable('workshop', $workshop);
        $template->setVariable('usuariosDisponiveis', $usuariosDisponiveis); 
        $template->render('public/inscricao/listar.php');
    }

    /**
     * Recebe um ID de usuário e de workshop e cria a inscrição.
     */
    public function inscrever() {
        $workshopId = $_POST['workshop_id'];
        $usuarioId = $_POST['usuario_id'];
    
        if ($workshopId && $usuarioId) {
            $this->inscricaoService->inscrever($usuarioId, $workshopId);
        }
    
        // Redireciona de volta para a mesma página de inscritos
        header('Location: ' . BASE_URL . 'inscricao/listarPorWorkshop/' . $workshopId);
        exit();
    }

    public function cancelar($params) {
        $workshopId = $params[0] ?? null;
        $usuarioId = $params[1] ?? null;
    
        $linhasAfetadas = 0; // Inicia a variável
        if ($workshopId && $usuarioId) {
            // Tenta cancelar e guarda o número de linhas afetadas
            $linhasAfetadas = $this->inscricaoService->cancelarInscricao($usuarioId, $workshopId);
        }

        // Redireciona de volta para a mesma lista de inscritos
        header('Location: ' . BASE_URL . 'inscricao/listarPorWorkshop/' . $workshopId);
        exit();
    }
}
?>