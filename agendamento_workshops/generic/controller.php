<?php
/**
 * Controlador Base
 * Futuramente, todos os controllers podem herdar dele para compartilhar métodos comuns.
 */
abstract class Controller {
    // Exemplo de um método que poderia ser útil em todos os controllers
    protected function redirect($location) {
        header('Location: ' . $location);
        exit();
    }
}
?>