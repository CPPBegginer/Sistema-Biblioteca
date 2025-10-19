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
    <title>Mis Préstamos - Lector</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #28a745; }
        .btn { padding: 8px 16px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; font-size: 0.9em; }
        .btn:hover { background: #218838; }
        .btn-primary { background: #007bff; }
        .btn-primary:hover { background: #0056b3; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
        .loans-list { margin: 20px 0; }
        .loan-item { border: 1px solid #e9ecef; padding: 20px; margin-bottom: 15px; border-radius: 8px; background: #f8f9fa; }
        .loan-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px; }
        .loan-title { font-size: 1.2em; font-weight: bold; color: #333; margin: 0; }
        .loan-status { padding: 4px 12px; border-radius: 12px; font-size: 0.8em; font-weight: bold; }
        .status-active { background: #d4edda; color: #155724; }
        .status-overdue { background: #f8d7da; color: #721c24; }
        .status-returned { background: #e2e3e5; color: #383d41; }
        .loan-meta { color: #666; font-size: 0.9em; }
        .loan-actions { display: flex; gap: 10px; margin-top: 15px; }
        .empty-state { text-align: center; padding: 40px; color: #666; }
        .empty-state h3 { color: #999; }
        .flash-message { padding: 15px; margin: 20px 0; border-radius: 5px; }
        .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .flash-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .due-date { font-weight: bold; }
        .due-date.overdue { color: #dc3545; }
        .due-date.near { color: #ffc107; }
        .due-date.ok { color: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📖 Mis Préstamos</h1>
            <div>
                <a href="/reader/dashboard" class="btn">← Dashboard</a>
                <a href="/reader/books" class="btn btn-primary">Buscar Libros</a>
            </div>
        </div>

        <?php if (isset($success)): ?>
            <div class="flash-message flash-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="flash-message flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <h2>Préstamos Activos (<?= count($activeLoans) ?>)</h2>
        
        <?php if (empty($activeLoans)): ?>
            <div class="empty-state">
                <h3>No tienes préstamos activos</h3>
                <p>¡Explora nuestro catálogo y encuentra tu próximo libro!</p>
                <a href="/reader/books" class="btn btn-primary">Buscar Libros</a>
            </div>
        <?php else: ?>
            <div class="loans-list">
                <?php foreach ($activeLoans as $loan): 
                    $dueDate = new DateTime($loan['due_date']);
                    $today = new DateTime();
                    $daysUntilDue = $today->diff($dueDate)->days;
                    $dueClass = $dueDate < $today ? 'overdue' : ($daysUntilDue <= 3 ? 'near' : 'ok');
                ?>
                    <div class="loan-item">
                        <div class="loan-header">
                            <h3 class="loan-title"><?= htmlspecialchars($loan['title']) ?></h3>
                            <span class="loan-status status-<?= $loan['status'] ?>">
                                <?= $loan['status'] === 'active' ? 'Activo' : ($loan['status'] === 'overdue' ? 'Vencido' : 'Devuelto') ?>
                            </span>
                        </div>
                        
                        <div class="loan-meta">
                            <p><strong>Autor:</strong> <?= htmlspecialchars($loan['author_name']) ?></p>
                            <p><strong>ISBN:</strong> <?= htmlspecialchars($loan['isbn'] ?? 'No asignado') ?></p>
                            <p><strong>Fecha de préstamo:</strong> <?= date('d/m/Y', strtotime($loan['loan_date'])) ?></p>
                            <p><strong>Fecha de devolución:</strong> 
                                <span class="due-date <?= $dueClass ?>">
                                    <?= date('d/m/Y', strtotime($loan['due_date'])) ?>
                                    <?= $dueDate < $today ? ' (Vencido)' : ($daysUntilDue <= 3 ? ' (Próximo a vencer)' : '') ?>
                                </span>
                            </p>
                        </div>
                        
                        <div class="loan-actions">
                            <form method="POST" action="/reader/loans/return/<?= $loan['id'] ?>">
                                <button type="submit" class="btn" 
                                        onclick="return confirm('¿Marcar \"<?= htmlspecialchars($loan['title']) ?>\" como devuelto?')">
                                    ✅ Devolver
                                </button>
                            </form>
                            
                            <?php if ($dueDate > $today): ?>
                                <form method="POST" action="/reader/loans/renew/<?= $loan['id'] ?>">
                                    <button type="submit" class="btn btn-warning" 
                                            onclick="return confirm('¿Renovar préstamo de \"<?= htmlspecialchars($loan['title']) ?>\" por 7 días más?')">
                                        🔄 Renovar
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($loanHistory)): ?>
            <h2 style="margin-top: 40px;">Historial de Préstamos</h2>
            <div class="loans-list">
                <?php foreach ($loanHistory as $loan): ?>
                    <div class="loan-item">
                        <div class="loan-header">
                            <h3 class="loan-title"><?= htmlspecialchars($loan['title']) ?></h3>
                            <span class="loan-status status-<?= $loan['status'] ?>">
                                <?= $loan['status'] === 'active' ? 'Activo' : ($loan['status'] === 'overdue' ? 'Vencido' : 'Devuelto') ?>
                            </span>
                        </div>
                        <div class="loan-meta">
                            <p><strong>Autor:</strong> <?= htmlspecialchars($loan['author_name']) ?></p>
                            <p><strong>Fecha de préstamo:</strong> <?= date('d/m/Y', strtotime($loan['loan_date'])) ?></p>
                            <p><strong>Fecha de devolución:</strong> 
                                <?= $loan['return_date'] ? date('d/m/Y', strtotime($loan['return_date'])) : 'Pendiente' ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>