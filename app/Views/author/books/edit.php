<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Libro - Autor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #007bff; }
        .btn { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        textarea { height: 100px; resize: vertical; }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
        .flash-error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
        .book-info { background: #e8f4fd; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Editar Libro</h1>
            <p>Actualiza la información de tu libro.</p>
        </div>

        <a href="/author/books" class="btn">← Volver a mis libros</a>

        <?php if (isset($error)): ?>
            <div class="flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($book)): ?>
            <div class="book-info">
                <p><strong>Libro:</strong> <?= htmlspecialchars($book['title']) ?></p>
                <p><strong>Creado:</strong> <?= date('d/m/Y', strtotime($book['created_at'])) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="/author/books/update/<?= $book['id'] ?? '' ?>" style="margin-top: 20px;">
            <div class="form-group">
                <label for="title">Título del Libro *</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($old['title'] ?? $book['title'] ?? '') ?>" required>
                <?php if (isset($errors['title'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['title']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($old['isbn'] ?? $book['isbn'] ?? '') ?>" placeholder="Ej: 978-8437600660">
                <?php if (isset($errors['isbn'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['isbn']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="publication_year">Año de Publicación</label>
                <input type="number" id="publication_year" name="publication_year" 
                       value="<?= htmlspecialchars($old['publication_year'] ?? $book['publication_year'] ?? '') ?>" 
                       min="1000" max="<?= date('Y') ?>" 
                       placeholder="<?= date('Y') ?>">
                <?php if (isset($errors['publication_year'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['publication_year']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea id="description" name="description" placeholder="Describe brevemente el contenido del libro..."><?= htmlspecialchars($old['description'] ?? $book['description'] ?? '') ?></textarea>
                <?php if (isset($errors['description'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['description']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="available">Disponible para préstamo</label>
                <select id="available" name="available">
                    <option value="1" <?= ($old['available'] ?? $book['available'] ?? '1') == '1' ? 'selected' : '' ?>>Sí</option>
                    <option value="0" <?= ($old['available'] ?? $book['available'] ?? '1') == '0' ? 'selected' : '' ?>>No</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
                <a href="/author/books" class="btn">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>