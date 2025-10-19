<?php
namespace App\Controllers;

use Core\Auth;
use Core\Session;
use Core\Middleware;
use App\Models\Book;
use Exception;

class AuthorController {
    protected $auth;
    protected $session;
    protected $bookModel;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->session = new Session();
        $this->bookModel = new Book();
    }
    
    public function dashboard() {
        $middleware = new Middleware();
        $middleware->author();
        
        $user = $this->auth->user();
        
        // Obtener estadísticas del autor
        $booksCount = $this->bookModel->fetch(
            "SELECT COUNT(*) as count FROM books WHERE author_id = ?", 
            [$user['id']]
        );
        
        $availableBooks = $this->bookModel->fetch(
            "SELECT COUNT(*) as count FROM books WHERE author_id = ? AND available = TRUE", 
            [$user['id']]
        );
        
        $totalLoans = $this->bookModel->fetch(
            "SELECT COUNT(*) as count FROM loans l 
             JOIN books b ON l.book_id = b.id 
             WHERE b.author_id = ?", 
            [$user['id']]
        );
        
        // Mostrar dashboard del autor
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Dashboard - Autor</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
                .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #007bff; }
                .user-info { background: #e8f5e8; padding: 20px; border-radius: 5px; margin-bottom: 30px; }
                .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0; }
                .stat-card { background: #f8f9fa; padding: 25px; text-align: center; border-radius: 8px; border-top: 4px solid #007bff; }
                .stat-number { font-size: 2.5em; font-weight: bold; color: #007bff; margin: 10px 0; }
                .menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
                .menu-card { background: white; padding: 25px; border-radius: 8px; border: 2px solid #e9ecef; text-align: center; transition: transform 0.3s, box-shadow 0.3s; }
                .menu-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .menu-card h3 { margin-top: 0; color: #333; }
                .btn { display: inline-block; padding: 12px 25px; background: #007bff; color: white; text-decoration: none; border-radius: 6px; margin: 5px; transition: background 0.3s; }
                .btn:hover { background: #0056b3; }
                .btn-success { background: #28a745; }
                .btn-success:hover { background: #218838; }
                .btn-danger { background: #dc3545; }
                .btn-danger:hover { background: #c82333; }
                .logout-btn { background: #6c757d; padding: 8px 15px; color: white; border: none; border-radius: 5px; cursor: pointer; }
                .logout-btn:hover { background: #5a6268; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📚 Dashboard del Autor</h1>
                    <form method='POST' action='/logout' style='display: inline;'>
                        <button type='submit' class='logout-btn'>Cerrar Sesión</button>
                    </form>
                </div>
                
                <div class='user-info'>
                    <h3>Bienvenido, " . htmlspecialchars($user['name']) . " 👨‍💼</h3>
                    <p><strong>Email:</strong> " . htmlspecialchars($user['email']) . " | <strong>Rol:</strong> Autor</p>
                </div>
                
                <div class='stats'>
                    <div class='stat-card'>
                        <h3>Total de Libros</h3>
                        <div class='stat-number'>" . $booksCount['count'] . "</div>
                        <p>Libros publicados</p>
                    </div>
                    <div class='stat-card'>
                        <h3>Disponibles</h3>
                        <div class='stat-number'>" . $availableBooks['count'] . "</div>
                        <p>Para préstamo</p>
                    </div>
                    <div class='stat-card'>
                        <h3>Préstamos Totales</h3>
                        <div class='stat-number'>" . $totalLoans['count'] . "</div>
                        <p>Histórico</p>
                    </div>
                </div>
                
                <div class='menu'>
                    <div class='menu-card'>
                        <h3>📖 Mis Libros</h3>
                        <p>Gestiona tu catálogo de libros publicados</p>
                        <a href='/author/books' class='btn'>Ver Mis Libros</a>
                    </div>
                    <div class='menu-card'>
                        <h3>➕ Nuevo Libro</h3>
                        <p>Agrega un nuevo libro a la biblioteca</p>
                        <a href='/author/books/create' class='btn btn-success'>Agregar Libro</a>
                    </div>
                    <div class='menu-card'>
                        <h3>📊 Estadísticas</h3>
                        <p>Ver reportes y análisis de tus libros</p>
                        <a href='/author/stats' class='btn'>Ver Estadísticas</a>
                    </div>
                </div>
                
                <div style='text-align: center; margin-top: 30px;'>
                    <a href='/' class='btn'>← Volver al Inicio</a>
                </div>
            </div>
        </body>
        </html>";
    }
    
    // LISTAR LIBROS DEL AUTOR
    public function books() {
        $middleware = new Middleware();
        $middleware->author();
        
        $user = $this->auth->user();
        $books = $this->bookModel->getBooksByAuthor($user['id']);
        
        view('author/books/index', [
            'books' => $books,
            'success' => $this->session->getFlash('success'),
            'error' => $this->session->getFlash('error')
        ]);
    }
    
    // MOSTRAR FORMULARIO DE CREACIÓN
    public function create() {
        $middleware = new Middleware();
        $middleware->author();
        
        view('author/books/create', [
            'errors' => $this->session->getFlash('errors') ?? [],
            'old' => $this->session->getFlash('old') ?? [],
            'error' => $this->session->getFlash('error')
        ]);
    }
    
    // GUARDAR NUEVO LIBRO
    public function store() {
        $middleware = new Middleware();
        $middleware->author();
        
        $user = $this->auth->user();
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'isbn' => trim($_POST['isbn'] ?? ''),
            'publication_year' => $_POST['publication_year'] ?? null,
            'description' => trim($_POST['description'] ?? ''),
            'available' => $_POST['available'] ?? 1,
            'author_id' => $user['id']
        ];
        
        // Validaciones
        $errors = $this->validateBook($data);
        
        if (!empty($errors)) {
            $this->session->setFlash('errors', $errors);
            $this->session->setFlash('old', $data);
            header('Location: /author/books/create');
            exit;
        }
        
        // Limpiar datos vacíos
        if (empty($data['isbn'])) $data['isbn'] = null;
        if (empty($data['publication_year'])) $data['publication_year'] = null;
        if (empty($data['description'])) $data['description'] = null;
        
        try {
            $bookId = $this->bookModel->createBook($data);
            $this->session->setFlash('success', '¡Libro creado exitosamente!');
            header('Location: /author/books');
            exit;
        } catch (Exception $e) {
            $this->session->setFlash('error', 'Error al crear el libro: ' . $e->getMessage());
            $this->session->setFlash('old', $data);
            header('Location: /author/books/create');
            exit;
        }
    }
    
    // MOSTRAR FORMULARIO DE EDICIÓN
    public function edit($id) {
        $middleware = new Middleware();
        $middleware->author();
        
        $user = $this->auth->user();
        $book = $this->bookModel->find($id);
        
        // Verificar que el libro pertenece al autor
        if (!$book || $book['author_id'] != $user['id']) {
            $this->session->setFlash('error', 'Libro no encontrado o no tienes permisos');
            header('Location: /author/books');
            exit;
        }
        
        view('author/books/edit', [
            'book' => $book,
            'errors' => $this->session->getFlash('errors') ?? [],
            'old' => $this->session->getFlash('old') ?? [],
            'error' => $this->session->getFlash('error')
        ]);
    }
    
    // ACTUALIZAR LIBRO
    public function update($id) {
        $middleware = new Middleware();
        $middleware->author();
        
        $user = $this->auth->user();
        $book = $this->bookModel->find($id);
        
        // Verificar que el libro pertenece al autor
        if (!$book || $book['author_id'] != $user['id']) {
            $this->session->setFlash('error', 'Libro no encontrado o no tienes permisos');
            header('Location: /author/books');
            exit;
        }
        
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'isbn' => trim($_POST['isbn'] ?? ''),
            'publication_year' => $_POST['publication_year'] ?? null,
            'description' => trim($_POST['description'] ?? ''),
            'available' => $_POST['available'] ?? 1
        ];
        
        // Validaciones
        $errors = $this->validateBook($data, $id);
        
        if (!empty($errors)) {
            $this->session->setFlash('errors', $errors);
            $this->session->setFlash('old', $data);
            header('Location: /author/books/edit/' . $id);
            exit;
        }
        
        // Limpiar datos vacíos
        if (empty($data['isbn'])) $data['isbn'] = null;
        if (empty($data['publication_year'])) $data['publication_year'] = null;
        if (empty($data['description'])) $data['description'] = null;
        
        try {
            $this->bookModel->updateBook($id, $data);
            $this->session->setFlash('success', '¡Libro actualizado exitosamente!');
            header('Location: /author/books');
            exit;
        } catch (Exception $e) {
            $this->session->setFlash('error', 'Error al actualizar el libro: ' . $e->getMessage());
            $this->session->setFlash('old', $data);
            header('Location: /author/books/edit/' . $id);
            exit;
        }
    }
    
    // ELIMINAR LIBRO
    public function delete($id) {
        $middleware = new Middleware();
        $middleware->author();
        
        $user = $this->auth->user();
        $book = $this->bookModel->find($id);
        
        // Verificar que el libro pertenece al autor
        if (!$book || $book['author_id'] != $user['id']) {
            $this->session->setFlash('error', 'Libro no encontrado o no tienes permisos');
            header('Location: /author/books');
            exit;
        }
        
        try {
            $this->bookModel->deleteBook($id);
            $this->session->setFlash('success', '¡Libro eliminado exitosamente!');
        } catch (Exception $e) {
            $this->session->setFlash('error', 'Error al eliminar el libro: ' . $e->getMessage());
        }
        
        header('Location: /author/books');
        exit;
    }
    
    // VALIDACIÓN DE LIBROS
    private function validateBook($data, $excludeId = null) {
        $errors = [];
        
        // Validar título
        if (empty($data['title'])) {
            $errors['title'] = 'El título es requerido';
        } elseif (strlen($data['title']) < 2) {
            $errors['title'] = 'El título debe tener al menos 2 caracteres';
        } elseif (strlen($data['title']) > 255) {
            $errors['title'] = 'El título no puede tener más de 255 caracteres';
        }
        
        // Validar ISBN si se proporciona
        if (!empty($data['isbn'])) {
            if (strlen($data['isbn']) > 20) {
                $errors['isbn'] = 'El ISBN no puede tener más de 20 caracteres';
            }
            
            // Verificar unicidad del ISBN
            $sql = "SELECT COUNT(*) as count FROM books WHERE isbn = ?";
            $params = [$data['isbn']];
            
            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            
            $result = $this->bookModel->fetch($sql, $params);
            if ($result['count'] > 0) {
                $errors['isbn'] = 'Este ISBN ya está registrado en el sistema';
            }
        }
        
        // Validar año de publicación
        if (!empty($data['publication_year'])) {
            $currentYear = date('Y');
            if ($data['publication_year'] < 1000 || $data['publication_year'] > $currentYear) {
                $errors['publication_year'] = 'El año de publicación debe estar entre 1000 y ' . $currentYear;
            }
        }
        
        // Validar descripción
        if (!empty($data['description']) && strlen($data['description']) > 1000) {
            $errors['description'] = 'La descripción no puede tener más de 1000 caracteres';
        }
        
        return $errors;
    }
    
    public function stats() {
        $middleware = new Middleware();
        $middleware->author();
        
        echo "<div class='container'>
            <h1>📊 Estadísticas</h1>
            <p>Próximamente: Reportes detallados de tus libros y préstamos.</p>
            <p><a href='/author/dashboard'>← Volver al dashboard</a></p>
        </div>";
    }
}