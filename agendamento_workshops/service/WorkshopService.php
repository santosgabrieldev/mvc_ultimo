<?php

/**
 * Camada de Serviço para a entidade Workshop.
 * Contém as regras de negócio e faz a ponte entre o Controller e o DAO.
 */
class WorkshopService {

    private $workshopDAO;
    protected $inscricaoService;

    /**
     * O construtor recebe uma implementação do DAO.
     * Isso permite que a gente troque o tipo de banco de dados no futuro
     * sem precisar alterar o serviço (Injeção de Dependência).
     */
    public function __construct(IWorkshopDAO $dao, InscricaoService $service) {
        $this->workshopDAO = $dao;
        $this->inscricaoService = $service;
    }

    public function listarTodos() {
        // Regra de negócio: Nenhuma por enquanto, apenas repassa a chamada.
        return $this->workshopDAO->getAll();
    }

    public function buscarPorId($id) {
        // Regra de negócio: Nenhuma por enquanto.
        return $this->workshopDAO->getById($id);
    }

    public function salvar($dados) {
        // Exemplo de regra de negócio que poderíamos ter aqui:
        // if (empty($dados['titulo'])) {
        //     throw new Exception("O título é obrigatório.");
        // }
        // if ($dados['data'] < date('Y-m-d')) {
        //     throw new Exception("Não é possível cadastrar workshops no passado.");
        // }

        // Se for uma atualização (tem ID), chama o update, senão, o insert.
        if (isset($dados['id']) && !empty($dados['id'])) {
            return $this->workshopDAO->update($dados);
        } else {
            return $this->workshopDAO->insert($dados);
        }
    }

    public function excluir($id) {
        // Exemplo de regra de negócio:
        // $inscricoes = $inscricaoDAO->buscarPorWorkshop($id);
        // if (count($inscricoes) > 0) {
        //     // Lógica para cancelar inscrições antes de excluir...
        // }

        $inscricoes = $this->inscricaoService->listarPorWorkshop($id);

        foreach ($inscricoes as $inscricao) {
            $this->inscricaoService->excluir($inscricao['inscricao_id']);
        }


        return $this->workshopDAO->delete($id);
    }
}
?>