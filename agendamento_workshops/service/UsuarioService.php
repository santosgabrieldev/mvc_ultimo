<?php

/**
 * Camada de Serviço para a entidade Usuario.
 */
class UsuarioService {

    private $usuarioDAO;

    /**
     * O construtor recebe uma implementação de IUsuarioDAO.
     */
    public function __construct(IUsuarioDAO $dao) {
        $this->usuarioDAO = $dao;
    }

    public function listarTodos() {
        return $this->usuarioDAO->getAll();
    }

    public function buscarPorId($id) {
        return $this->usuarioDAO->getById($id);
    }

    /**
     * Salva um usuário, decidindo se é uma inserção ou atualização.
     * @param array $dados Os dados do usuário (nome, email, e opcionalmente id).
     * @return bool True se sucesso, false se falha.
     */
    public function salvar(array $dados) {
        // Exemplo de regra de negócio: validação de e-mail.
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            // Em um sistema real, poderíamos lançar uma exceção ou retornar uma mensagem de erro.
            // throw new Exception("Formato de e-mail inválido.");
            return false; 
        }

        // Exemplo de regra de negócio: verificar se e-mail já existe (apenas na criação)
        if (empty($dados['id'])) {
            $existente = $this->usuarioDAO->getByEmail($dados['email']);
            if ($existente) {
                // throw new Exception("Este e-mail já está em uso.");
                return false;
            }
        }

        // Decide se deve inserir um novo ou atualizar um existente
        if (isset($dados['id']) && !empty($dados['id'])) {
            return $this->usuarioDAO->update($dados);
        } else {
            return $this->usuarioDAO->insert($dados);
        }
    }

    public function excluir($id) {
        // Exemplo de regra de negócio:
        // Antes de excluir um usuário, verificar se ele não é o último administrador do sistema.
        // if ($this->isLastAdmin($id)) {
        //     throw new Exception("Não é possível excluir o último administrador.");
        // }
        return $this->usuarioDAO->delete($id);
    }
}
?>