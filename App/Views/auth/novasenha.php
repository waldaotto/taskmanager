<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= CSS_PATH ?>auth/auth.css">
    <title>Recuperação</title>
</head>
<body>
    <main>
        <h2>
            Recuperação
        </h2>
        <div class="form-login">
            <form action="/auth/recuperar/h" method="post">
                <label for="senha">Sua senha</label>
                <input type="password" name="senha" id="senha" required>

                <label for="senha-confirm">Confirmar senha</label>
                <input type="password" name="senha-confirm" id="senha-confirm" required>

                <input type="submit" value="Alterar senha">
        </form>
        </div>
        <?php if (!empty($message)): ?>
        <div class="message-login">
            <span><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>