

<h2>Workshops Agendados</h2>
<p><a href="workshop/novo">Adicionar Novo Workshop</a></p>

<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Descrição</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($workshops)): ?>
            <tr>
                <td colspan="4">Nenhum workshop cadastrado no momento.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($workshops as $workshop): ?>
                <tr>
                    <td><?= htmlspecialchars($workshop['titulo']) ?></td>
                    <td><?= htmlspecialchars($workshop['descricao']) ?></td>
                    <td><?= date('d/m/Y', strtotime($workshop['data'])) ?></td>
                    <td>
                        <a href="inscricao/listarPorWorkshop/<?= $workshop['id'] ?>">Inscrições</a> |
                        <a href="workshop/editar/<?= $workshop['id'] ?>">Editar</a> |
                        <a href="workshop/excluir/<?= $workshop['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este workshop?');">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

