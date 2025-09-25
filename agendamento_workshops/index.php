<?php
// Ativa a exibição de erros
ini_set('display_errors', 1);
error_reporting(E_ALL);

// DEFINE A URL BASE DO PROJETO
define('BASE_URL', 'http://localhost/agendamento_workshops/');

// Carrega o autoloader
require_once 'generic/autoload.php';

// --- ROTEAMENTO FINAL E ROBUSTO ---

$url = isset($_GET['url']) ? $_GET['url'] : 'home/index';
$partes = explode('/', rtrim($url, '/')); // Adicionado rtrim aqui para limpar a URL

$controller_nome = array_shift($partes);
$action_nome = array_shift($partes) ?? 'index';
// $parametros = $partes; // <-- Linha antiga que causava o problema

// INÍCIO DO AJUSTE
// 1. Pegamos os parâmetros restantes da URL. Para 'inscricao/cancelar/2/4', será ['2', '4'].
$parametros_url = $partes;

// 2. O AJUSTE CHAVE: Colocamos esse array de parâmetros DENTRO de outro array.
// Isso garante que call_user_func_array passe ['2', '4'] como um ÚNICO argumento.
$parametros = [$parametros_url];
// FIM DO AJUSTE

$controller_classe = ucfirst($controller_nome) . 'Controller';

// --- VERIFICAÇÃO E EXECUÇÃO (VERSÃO FINAL) ---

if (class_exists($controller_classe)) {

    // Lógica de Injeção de Dependência
    if ($controller_classe == 'InscricaoController' || $controller_classe == 'WorkshopController') {
        $inscricaoDAO = new InscricaoDAO();
        $workshopDAO = new WorkshopDAO();
        $usuarioDAO = new UsuarioDAO();

        $inscricaoService = new InscricaoService($inscricaoDAO);
        $workshopService = new WorkshopService($workshopDAO, $inscricaoService);
        $usuarioService = new UsuarioService($usuarioDAO);

        if ($controller_classe == 'InscricaoController') {
            $controller = new InscricaoController($inscricaoService, $workshopService, $usuarioService);
        } else { // WorkshopController
            $controller = new WorkshopController($workshopService, $usuarioService);
        }
    } else if ($controller_classe == 'HomeController') {
        // Caso especial para o HomeController, que não tem dependências
        $controller = new HomeController();
    } else {
        // Lógica Padrão (ex: UsuarioController)
        $dao_classe = ucfirst($controller_nome) . 'DAO';
        $service_classe = ucfirst($controller_nome) . 'Service';

        if (class_exists($dao_classe) && class_exists($service_classe)) {
            $dao = new $dao_classe();
            $service = new $service_classe($dao);
            $controller = new $controller_classe($service);
        } else {
            die("Erro: Não foi possível carregar as dependências para o controller '$controller_classe'.");
        }
    }

    // CHAMADA PADRONIZADA DA AÇÃO
    if (method_exists($controller, $action_nome)) {
        // Agora, $parametros é [['2', '4']], e a chamada será $controller->cancelar(['2', '4'])
        call_user_func_array([$controller, $action_nome], $parametros);
    } else {
        echo "Erro: A ação '$action_nome' não foi encontrada no controller '$controller_classe'.";
    }

} else {
    // CORRIGIDO: Se o controller não for encontrado, exibe uma página de erro 404.
    // O caso 'home/index' agora é tratado como um controller normal.
    header("HTTP/1.0 404 Not Found");
    echo "<h1>Erro 404 - Página Não Encontrada</h1>";
    echo "<p>O controller '$controller_classe' não foi encontrado.</p>";
}
?>