<?php
use Core\Auth;
$auth = new Auth();
$user = $auth->user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Libros - Autor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #007bff; }
        .btn { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin: 20px 0; }
        .book-card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: #f9f9f9; }
        .book-card h3 { margin-top: 0; color: #333; }
        .book-meta { color: #666; font-size: 0.9em; margin: 10px 0; }
        .book-actions { display: flex; gap: 10px; margin-top: 15px; }
        .empty-state { text-align: center; padding: 40px; color: #666; }
        .empty-state h3 { color: #999; }
        .flash-message { padding: 15px; margin: 20px 0; border-radius: 5px; }
        .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .flash-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .status-available { color: #28a745; font-weight: bold; }
        .status-unavailable { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Mis Libros Publicados</h1>
            <div>
                <a href="/author/dashboard" class="btn">← Dashboard</a>
                <a href="/author/books/create" class="btn btn-success">➕ Agregar Libro</a>
            </div>
        </div>

        <?php if (isset($success)): ?>
            <div class="flash-message flash-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="flash-message flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (empty($books)): ?>
            <div class="empty-state">
                <h3>No tienes libros publicados aún</h3>
                <p>Comienza agregando tu primer libro al sistema.</p>
                <a href="/author/books/create" class="btn btn-success">Publicar mi primer libro</a>
            </div>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <div class="book-meta">
                            <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn'] ?? 'No asignado') ?></p>
                            <p><strong>Año:</strong> <?= htmlspecialchars($book['publication_year'] ?? 'No especificado') ?></p>
                            <p><strong>Estado:</strong> 
                                <span class="<?= $book['available'] ? 'status-available' : 'status-unavailable' ?>">
                                    <?= $book['available'] ? 'Disponible' : 'No disponible' ?>
                                </span>
                            </p>
                            <p><strong>Préstamos activos:</strong> <?= $book['active_loans'] ?? 0 ?></p>
                            <?php if ($book['description']): ?>
                                <p><strong>Descripción:</strong> <?= htmlspecialchars(substr($book['description'], 0, 100)) ?>...</p>
                            <?php endif; ?>
                        </div>
                        <div class="book-actions">
                            <a href="/author/books/edit/<?= $book['id'] ?>" class="btn">✏️ Editar</a>
                            <form method="POST" action="/author/books/delete/<?= $book['id'] ?>" style="display: inline;" onsubmit="return confirm('¿Estás seguro de que quieres eliminar este libro?');">
                                <button type="submit" class="btn btn-danger">🗑️ Eliminar</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="margin-top: 20px;">
                <p><strong>Total de libros:</strong> <?= count($books) ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>