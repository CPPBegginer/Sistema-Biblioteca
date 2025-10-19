<?php

namespace App\Controllers;

use Core\Auth;
use Core\Session;
use Core\Middleware;
use App\Models\Book;
use App\Models\Loan;

class ReaderController
{
    protected $auth;
    protected $session;
    protected $bookModel;
    protected $loanModel;

    public function __construct()
    {
        $this->auth = new Auth();
        $this->session = new Session();
        $this->bookModel = new Book();
        $this->loanModel = new Loan();
    }

    public function dashboard()
    {
        $middleware = new Middleware();
        $middleware->reader();

        $user = $this->auth->user();

        // Obtener estadísticas del lector
        $activeLoansCount = $this->loanModel->count(
            ["user_id = ?", "status = 'active'"],
            [$user['id']]
        );

        $totalLoans = $this->loanModel->count(["user_id = ?"], [$user['id']]);

        $availableBooks = $this->bookModel->count(["available = TRUE"]);

        // Obtener préstamos activos recientes
        $recentLoans = $this->loanModel->getActiveLoansByUser($user['id']);

        // Mostrar dashboard del lector
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Dashboard - Lector</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
                .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #28a745; }
                .user-info { background: #e8f4fd; padding: 20px; border-radius: 5px; margin-bottom: 30px; }
                .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0; }
                .stat-card { background: #f8f9fa; padding: 25px; text-align: center; border-radius: 8px; border-top: 4px solid #28a745; }
                .stat-number { font-size: 2.5em; font-weight: bold; color: #28a745; margin: 10px 0; }
                .menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
                .menu-card { background: white; padding: 25px; border-radius: 8px; border: 2px solid #e9ecef; text-align: center; transition: transform 0.3s, box-shadow 0.3s; }
                .menu-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .menu-card h3 { margin-top: 0; color: #333; }
                .recent-loans { margin: 30px 0; }
                .loan-item { border-left: 4px solid #28a745; padding: 15px; margin: 10px 0; background: #f8f9fa; }
                .btn { display: inline-block; padding: 12px 25px; background: #28a745; color: white; text-decoration: none; border-radius: 6px; margin: 5px; transition: background 0.3s; }
                .btn:hover { background: #218838; }
                .btn-primary { background: #007bff; }
                .btn-primary:hover { background: #0056b3; }
                .logout-btn { background: #6c757d; padding: 8px 15px; color: white; border: none; border-radius: 5px; cursor: pointer; }
                .logout-btn:hover { background: #5a6268; }
                .due-soon { border-left-color: #ffc107; background: #fff3cd; }
                .overdue { border-left-color: #dc3545; background: #f8d7da; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📖 Dashboard del Lector</h1>
                    <form method='POST' action='/logout' style='display: inline;'>
                        <button type='submit' class='logout-btn'>Cerrar Sesión</button>
                    </form>
                </div>
                
                <div class='user-info'>
                    <h3>Bienvenido, " . htmlspecialchars($user['name']) . " 👨‍🎓</h3>
                    <p><strong>Email:</strong> " . htmlspecialchars($user['email']) . " | <strong>Rol:</strong> Lector</p>
                </div>
                
                <div class='stats'>
                    <div class='stat-card'>
                        <h3>Préstamos Activos</h3>
                        <div class='stat-number'>" . $activeLoansCount . "</div>
                        <p>de 3 permitidos</p>
                    </div>
                    <div class='stat-card'>
                        <h3>Total Préstamos</h3>
                        <div class='stat-number'>" . $totalLoans . "</div>
                        <p>Histórico</p>
                    </div>
                    <div class='stat-card'>
                        <h3>Libros Disponibles</h3>
                        <div class='stat-number'>" . $availableBooks . "</div>
                        <p>En catálogo</p>
                    </div>
                </div>
                
                <div class='menu'>
                    <div class='menu-card'>
                        <h3>📚 Buscar Libros</h3>
                        <p>Explora nuestro catálogo de libros disponibles</p>
                        <a href='/reader/books' class='btn'>Explorar Catálogo</a>
                    </div>
                    <div class='menu-card'>
                        <h3>📖 Mis Préstamos</h3>
                        <p>Gestiona tus préstamos activos e historial</p>
                        <a href='/reader/loans' class='btn btn-primary'>Ver Mis Préstamos</a>
                    </div>
                    <div class='menu-card'>
                        <h3>📊 Mi Actividad</h3>
                        <p>Consulta tu historial de lectura</p>
                        <a href='/reader/history' class='btn'>Ver Historial</a>
                    </div>
                </div>";

        // Mostrar préstamos activos recientes
        if (!empty($recentLoans)) {
            echo "<div class='recent-loans'>
                    <h3>📋 Tus Préstamos Activos</h3>";

            foreach ($recentLoans as $loan) {
                $dueDate = new \DateTime($loan['due_date']);
                $today = new \DateTime();
                $daysUntilDue = $today->diff($dueDate)->days;

                $loanClass = '';
                if ($dueDate < $today) {
                    $loanClass = 'overdue';
                } elseif ($daysUntilDue <= 3) {
                    $loanClass = 'due-soon';
                }

                echo "<div class='loan-item $loanClass'>
                        <strong>" . htmlspecialchars($loan['title']) . "</strong><br>
                        <small>Vence: " . date('d/m/Y', strtotime($loan['due_date'])) .
                    ($dueDate < $today ? ' ⚠️ Vencido' : ($daysUntilDue <= 3 ? ' ⏳ Próximo a vencer' : '')) . "</small>
                      </div>";
            }

            echo "</div>";
        }

        echo "<div style='text-align: center; margin-top: 30px;'>
                    <a href='/' class='btn'>← Volver al Inicio</a>
                </div>
            </div>
        </body>
        </html>";
    }

    // CATÁLOGO DE LIBROS
    // CATÁLOGO DE LIBROS
    public function books()
    {
        $middleware = new Middleware();
        $middleware->reader();

        $user = $this->auth->user();
        $search = $_GET['search'] ?? '';
        $books = $this->bookModel->getBooksForReaders($search);

        // Obtener conteo de préstamos activos para el usuario
        $activeLoansCount = $this->loanModel->count(
            ["user_id = ?", "status = 'active'"],
            [$user['id']]
        );

        view('reader/books/index', [
            'books' => $books,
            'search' => $search,
            'activeLoansCount' => $activeLoansCount, 
            'success' => $this->session->getFlash('success'),
            'error' => $this->session->getFlash('error')
        ]);
    }

    // MIS PRÉSTAMOS
    public function loans()
    {
        $middleware = new Middleware();
        $middleware->reader();

        $user = $this->auth->user();
        $activeLoans = $this->loanModel->getActiveLoansByUser($user['id']);
        $loanHistory = $this->loanModel->getLoanHistoryByUser($user['id']);

        // Filtrar solo el historial (excluir activos)
        $loanHistory = array_filter($loanHistory, function ($loan) {
            return $loan['status'] !== 'active';
        });

        view('reader/loans/index', [
            'activeLoans' => $activeLoans,
            'loanHistory' => $loanHistory,
            'success' => $this->session->getFlash('success'),
            'error' => $this->session->getFlash('error')
        ]);
    }

    // SOLICITAR PRÉSTAMO
    public function requestLoan()
    {
        $middleware = new Middleware();
        $middleware->reader();

        $user = $this->auth->user();
        $bookId = $_POST['book_id'] ?? null;

        if (!$bookId) {
            $this->session->setFlash('error', 'Libro no especificado');
            header('Location: /reader/books');
            exit;
        }

        try {
            $loanId = $this->loanModel->createLoan($bookId, $user['id']);
            $this->session->setFlash('success', '¡Préstamo solicitado exitosamente!');
        } catch (\Exception $e) {
            $this->session->setFlash('error', $e->getMessage());
        }

        header('Location: /reader/books');
        exit;
    }

    // DEVOLVER LIBRO
    public function returnLoan($loanId)
    {
        $middleware = new Middleware();
        $middleware->reader();

        $user = $this->auth->user();

        // Verificar que el préstamo pertenece al usuario
        $loan = $this->loanModel->find($loanId);
        if (!$loan || $loan['user_id'] != $user['id']) {
            $this->session->setFlash('error', 'Préstamo no encontrado');
            header('Location: /reader/loans');
            exit;
        }

        try {
            $this->loanModel->returnBook($loanId);
            $this->session->setFlash('success', '¡Libro devuelto exitosamente!');
        } catch (\Exception $e) {
            $this->session->setFlash('error', $e->getMessage());
        }

        header('Location: /reader/loans');
        exit;
    }

    // RENOVAR PRÉSTAMO
    public function renewLoan($loanId)
    {
        $middleware = new Middleware();
        $middleware->reader();

        $user = $this->auth->user();

        // Verificar que el préstamo pertenece al usuario
        $loan = $this->loanModel->find($loanId);
        if (!$loan || $loan['user_id'] != $user['id']) {
            $this->session->setFlash('error', 'Préstamo no encontrado');
            header('Location: /reader/loans');
            exit;
        }

        try {
            $this->loanModel->renewLoan($loanId);
            $this->session->setFlash('success', '¡Préstamo renovado por 7 días más!');
        } catch (\Exception $e) {
            $this->session->setFlash('error', $e->getMessage());
        }

        header('Location: /reader/loans');
        exit;
    }

    // HISTORIAL (placeholder)
    public function history()
    {
        $middleware = new Middleware();
        $middleware->reader();

        echo "<div class='container'>
            <h1>📊 Mi Historial de Lectura</h1>
            <p>Próximamente: Reporte detallado de tu actividad de lectura.</p>
            <p><a href='/reader/dashboard'>← Volver al dashboard</a></p>
        </div>";
    }
}
