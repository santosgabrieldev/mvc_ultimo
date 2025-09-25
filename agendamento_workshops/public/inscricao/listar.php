<h2>Inscritos no Workshop: "<?= htmlspecialchars($workshop['titulo']) ?>"</h2>

<!-- INÍCIO DO FORMULÁRIO DE INSCRIÇÃO -->
<div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
    <h4>Inscrever Usuário Existente</h4>
    <form action="inscricao/inscrever" method="POST">
        <!-- Campo escondido para enviar o ID do workshop junto com o formulário -->
        <input type="hidden" name="workshop_id" value="<?= $workshop['id'] ?>">

        <label for="usuario_id">Selecione o usuário:</label>
        <select name="usuario_id" id="usuario_id" required style="width:100%; padding: 8px; margin-bottom: 10px;">
            <option value="">-- Escolha um participante --</option>
            
            <!-- Loop para preencher a lista com os usuários do sistema -->
            <?php foreach ($usuariosDisponiveis as $usuario): ?>
                <option value="<?= $usuario['id'] ?>">
                    <?= htmlspecialchars($usuario['nome']) ?> (<?= htmlspecialchars($usuario['email']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="Inscrever">
    </form>
</div>
<!-- FIM DO FORMULÁRIO -->

<hr>

<h4>Participantes Atuais</h4>
<?php if (empty($inscricoes)): ?>
    <p>Ainda não há ninguém inscrito neste workshop.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nome do Inscrito</th>
                <th>E-mail</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inscricoes as $inscricao): ?>
                <tr>
                    <td><?= htmlspecialchars($inscricao['nome']) ?></td>
                    <td><?= htmlspecialchars($inscricao['email']) ?></td>
                    <td>
                        <a href="inscricao/cancelar/<?= $inscricao['workshop_id'] ?>/<?= $inscricao['usuario_id'] ?>" onclick="return confirm('Tem certeza que deseja remover esta inscrição?');">
                            Remover
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p style="margin-top: 20px;"><a href="workshop/listar">Voltar para a Lista de Workshops</a></p>