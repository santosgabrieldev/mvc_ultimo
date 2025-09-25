<?php
/**
 * Factory para a conexão com o banco de dados.
 * Centraliza a criação da instância de conexão.
 */
class MysqlFactory {
    public static function getConexao() {
        // A fábrica apenas repassa a chamada para o Singleton
        return MysqlSingleton::getInstance();
    }
}
?>