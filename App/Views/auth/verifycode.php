<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= CSS_PATH ?>auth/auth.css">
    <title>Recuperar senha</title>
</head>
    <body>
        <div class="login-container">
        <main>
            <h2>
                Recuperação de Senha
            </h2>
            <div class="form-login">
                <form action="/auth/recuperar/c" method="post">
                    <span>Um codigo de 5 digitos foi enviado para seu e-mail!</span>
                    <label for="email">Codigo de recuperação</label>
                    <input type="text" name="code" id="code" placeholder="Ex: 12345" required maxlength="5">
                    <input type="submit" value="Recuperar">
            </div>
            <?php if (!empty($message)): ?>
            <div class="message-login">
                <span><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <?php endif; ?>
        </main>
        </div>
    </body>
</html>