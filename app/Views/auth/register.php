<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Biblioteca</title>
    <style>
        .error { color: red; font-size: 14px; margin: 5px 0; }
        .success { color: green; margin: 10px 0; }
        .form-group { margin: 15px 0; }
        label { display: block; margin-bottom: 5px; }
        input, select { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .container { max-width: 400px; margin: 50px auto; padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registrarse</h1>

        <form method="POST" action="/register">
            <div class="form-group">
                <label>Nombre completo:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
                <?php if (isset($errors['name'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['name']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
                <?php if (isset($errors['password'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Tipo de usuario:</label>
                <select name="role">
                    <option value="reader" <?= ($old['role'] ?? '') === 'reader' ? 'selected' : '' ?>>Lector</option>
                    <option value="author" <?= ($old['role'] ?? '') === 'author' ? 'selected' : '' ?>>Autor</option>
                </select>
                <?php if (isset($errors['role'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['role']) ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit">Registrarse</button>
        </form>
        
        <p><a href="/Biblioteca-Ciudad/app/Views/auth/login.php">¿Ya tienes cuenta? Inicia sesión</a></p>
        <p><a href="/">Volver al inicio</a></p>
    </div>
</body>
</html>