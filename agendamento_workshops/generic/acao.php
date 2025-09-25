<?php
/**
 * Classe base para representar uma Ação a ser executada.
 * Em um sistema mais complexo, poderíamos ter classes como ListarWorkshopAcao, SalvarWorkshopAcao, etc.
 */
abstract class Acao {
    abstract public function executar();
}
?>