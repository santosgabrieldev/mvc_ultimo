

<h2><?= isset($workshop['id']) ? 'Editar Workshop' : 'Adicionar Novo Workshop' ?></h2>

<form action="workshop/salvar" method="POST">
    
    <input type="hidden" name="id" value="<?= isset($workshop['id']) ? $workshop['id'] : '' ?>">

    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo" required value="<?= isset($workshop['titulo']) ? htmlspecialchars($workshop['titulo']) : '' ?>">

    <label for="descricao">Descrição:</label>
    <textarea id="descricao" name="descricao" rows="4"><?= isset($workshop['descricao']) ? htmlspecialchars($workshop['descricao']) : '' ?></textarea>

    <label for="data">Data:</label>
    <input type="date" id="data" name="data" required value="<?= isset($workshop['data']) ? $workshop['data'] : '' ?>">

    <input type="submit" value="Salvar">
</form>

<p><a href="workshop/listar">Voltar para a Lista</a></p>

