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
    <title>Catálogo de Libros - Lector</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #28a745; }
        .btn { padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn:hover { background: #218838; }
        .btn-primary { background: #007bff; }
        .btn-primary:hover { background: #0056b3; }
        .search-box { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        .search-form { display: flex; gap: 10px; }
        .search-form input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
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
        .author-badge { background: #e8f4fd; color: #0066cc; padding: 3px 8px; border-radius: 12px; font-size: 0.8em; }
        .stats-box { background: #e8f5e8; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Catálogo de Libros</h1>
            <div>
                <a href="/reader/dashboard" class="btn">← Dashboard</a>
                <a href="/reader/loans" class="btn btn-primary">Mis Préstamos</a>
            </div>
        </div>

        <?php if (isset($success)): ?>
            <div class="flash-message flash-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="flash-message flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Mostrar estadísticas del lector -->
        <div class="stats-box">
            <h3>📊 Tu Estado Actual</h3>
            <p>
                <strong>Préstamos activos:</strong> 
                <?php
                $loanModel = new App\Models\Loan();
                $activeLoansCount = $loanModel->count(
                    ["user_id = ?", "status = 'active'"], 
                    [$user['id']]
                );
                echo $activeLoansCount . " de 3 permitidos";
                ?>
            </p>
            <p><strong>Libros disponibles en catálogo:</strong> <?= count($books) ?></p>
        </div>

        <div class="search-box">
            <h3>🔍 Buscar Libros</h3>
            <form method="GET" action="/reader/books" class="search-form">
                <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" 
                       placeholder="Buscar por título, autor o descripción...">
                <button type="submit" class="btn">Buscar</button>
                <?php if (!empty($search)): ?>
                    <a href="/reader/books" class="btn">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($books)): ?>
            <div class="empty-state">
                <h3>No se encontraron libros</h3>
                <p><?= !empty($search) ? 'Prueba con otros términos de búsqueda.' : 'No hay libros disponibles en este momento.' ?></p>
                <?php if (empty($search)): ?>
                    <a href="/author/dashboard" class="btn">¿Eres autor? Agrega algunos libros</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <div class="book-meta">
                            <p><span class="author-badge">✍️ <?= htmlspecialchars($book['author_name']) ?></span></p>
                            <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn'] ?? 'No asignado') ?></p>
                            <p><strong>Año:</strong> <?= htmlspecialchars($book['publication_year'] ?? 'No especificado') ?></p>
                            <?php if ($book['description']): ?>
                                <p><strong>Descripción:</strong> <?= htmlspecialchars(substr($book['description'], 0, 120)) ?>...</p>
                            <?php endif; ?>
                        </div>
                        <div class="book-actions">
                            <?php if ($activeLoansCount < 3): ?>
                                <form method="POST" action="/reader/loans/request">
                                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                    <button type="submit" class="btn" 
                                            onclick="return confirm('¿Solicitar préstamo de \"<?= htmlspecialchars($book['title']) ?>\"?')">
                                        📖 Solicitar Préstamo
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn" disabled style="background: #6c757d;">
                                    ❌ Límite alcanzado
                                </button>
                                <small style="display: block; color: #666; margin-top: 5px;">
                                    Tienes 3 préstamos activos. Devuelve uno para solicitar más.
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="margin-top: 20px; text-align: center;">
                <p><strong>Libros encontrados:</strong> <?= count($books) ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>