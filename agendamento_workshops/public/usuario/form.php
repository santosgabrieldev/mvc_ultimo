<h2><?= isset($usuario['id']) ? 'Editar Usuário' : 'Adicionar Novo Usuário' ?></h2>

<form action="usuario/salvar" method="POST">
    
    <input type="hidden" name="id" value="<?= isset($usuario['id']) ? $usuario['id'] : '' ?>">

    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" required value="<?= isset($usuario['nome']) ? htmlspecialchars($usuario['nome']) : '' ?>">

    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" required value="<?= isset($usuario['email']) ? htmlspecialchars($usuario['email']) : '' ?>">

    <input type="submit" value="Salvar">
</form>

<p><a href="usuario/listar">Voltar para a Lista</a></p>