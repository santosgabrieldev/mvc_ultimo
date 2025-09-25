<?php

/**
 * Implementação do DAO de Usuario para o banco de dados MySQL.
 */
class UsuarioDAO implements IUsuarioDAO {

    public function getAll() {
        $usuarios = [];
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "SELECT * FROM usuarios ORDER BY nome ASC";
            $stmt = $conexao->prepare($sql);
            $stmt->execute();
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Logar ou tratar o erro
        }
        return $usuarios;
    }

    public function getById($id) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "SELECT * FROM usuarios WHERE id = :id";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getByEmail($email) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function insert(array $dados) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "INSERT INTO usuarios (nome, email) VALUES (:nome, :email)";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':nome', $dados['nome']);
            $stmt->bindValue(':email', $dados['email']);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update(array $dados) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "UPDATE usuarios SET nome = :nome, email = :email WHERE id = :id";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':nome', $dados['nome']);
            $stmt->bindValue(':email', $dados['email']);
            $stmt->bindValue(':id', $dados['id'], PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "DELETE FROM usuarios WHERE id = :id";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>