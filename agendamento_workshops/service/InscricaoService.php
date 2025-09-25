<?php

/**
 * Camada de Serviço para a entidade Inscrição.
 */
class InscricaoService {

    private $inscricaoDAO;

    /**
     * O construtor recebe uma implementação de IInscricaoDAO.
     */
    public function __construct(IInscricaoDAO $dao) {
        $this->inscricaoDAO = $dao;
    }

    /**
     * Lista todos os usuários inscritos em um workshop.
     * @param int $workshopId O ID do workshop.
     * @return array A lista de inscritos.
     */
    public function listarPorWorkshop($workshopId) {
        if (empty($workshopId)) {
            return []; // Retorna vazio se não for um workshop válido
        }
        return $this->inscricaoDAO->findByWorkshopId($workshopId);
    }

    /**
     * Inscreve um usuário em um workshop.
     * @param int $usuarioId O ID do usuário.
     * @param int $workshopId O ID do workshop.
     * @return bool True se a inscrição foi bem-sucedida, false caso contrário.
     */
    public function inscrever($usuarioId, $workshopId) {
        // REGRA DE NEGÓCIO: Verificar se o usuário já está inscrito.
        $jaInscrito = $this->inscricaoDAO->isSubscribed($usuarioId, $workshopId);

        if ($jaInscrito) {
            // Em um sistema real, poderíamos lançar uma exceção ou retornar uma mensagem.
            // Por enquanto, apenas retornamos false para indicar que a operação não foi realizada.
            return false;
        }

        // Se não estiver inscrito, prossegue com a inscrição.
        return $this->inscricaoDAO->subscribe($usuarioId, $workshopId);
    }

    /**
     * Cancela a inscrição de um usuário em um workshop.
     * @param int $usuarioId O ID do usuário.
     * @param int $workshopId O ID do workshop.
     * @return bool True se o cancelamento foi bem-sucedido, false caso contrário.
     */
    public function cancelarInscricao($usuarioId, $workshopId) {
        // Aqui poderíamos ter outras regras, como "não é possível cancelar
        // a inscrição 24h antes do workshop", por exemplo.
        return $this->inscricaoDAO->unsubscribe($usuarioId, $workshopId);
    }

    public function excluir($id){
        return $this->inscricaoDAO->delete($id);
    }
}
?>