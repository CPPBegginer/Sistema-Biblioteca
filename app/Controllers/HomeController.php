<?php
namespace App\Controllers;

use Core\Auth;
use Core\Session;
use Core\Database;
use Exception;

class HomeController {
    protected $auth;
    protected $session;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->session = new Session();
    }
    
    public function index() {
        $user = $this->auth->user();
        $welcomeMessage = '';
        
        if ($this->auth->check()) {
            $welcomeMessage = "Bienvenido de vuelta, " . htmlspecialchars($user['name']) . "!";
        }
        
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Sistema de Biblioteca</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 0; 
                    padding: 20px; 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                }
                .container { 
                    max-width: 1000px; 
                    margin: 0 auto; 
                    background: white; 
                    padding: 30px; 
                    border-radius: 15px; 
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                }
                .header { 
                    text-align: center; 
                    margin-bottom: 30px; 
                    color: #333;
                }
                .welcome { 
                    background: #e8f5e8; 
                    padding: 15px; 
                    border-radius: 8px; 
                    margin-bottom: 20px;
                    text-align: center;
                    font-size: 1.2em;
                }
                .cards { 
                    display: grid; 
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
                    gap: 20px; 
                    margin: 30px 0; 
                }
                .card { 
                    background: #f8f9fa; 
                    padding: 25px; 
                    border-radius: 10px; 
                    border-left: 5px solid #007bff;
                }
                .card.author { border-left-color: #007bff; }
                .card.reader { border-left-color: #28a745; }
                .card h3 { margin-top: 0; color: #333; }
                .btn { 
                    display: inline-block; 
                    padding: 12px 25px; 
                    background: #007bff; 
                    color: white; 
                    text-decoration: none; 
                    border-radius: 6px; 
                    margin: 5px;
                    transition: background 0.3s;
                }
                .btn:hover { background: #0056b3; }
                .btn-success { background: #28a745; }
                .btn-success:hover { background: #218838; }
                .btn-danger { background: #dc3545; }
                .btn-danger:hover { background: #c82333; }
                .auth-links { text-align: center; margin: 20px 0; }
                .flash-message { 
                    padding: 15px; 
                    margin: 20px 0; 
                    border-radius: 5px; 
                    text-align: center;
                }
                .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
                .flash-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📚 Sistema de Gestión de Biblioteca</h1>
                    <p>Gestiona libros, autores y préstamos de manera eficiente</p>
                </div>
                
                " . ($this->session->getFlash('success') ? 
                    "<div class='flash-message flash-success'>" . htmlspecialchars($this->session->getFlash('success')) . "</div>" : "") . "
                
                " . ($this->session->getFlash('error') ? 
                    "<div class='flash-message flash-error'>" . htmlspecialchars($this->session->getFlash('error')) . "</div>" : "") . "
                
                " . ($welcomeMessage ? 
                    "<div class='welcome'>" . htmlspecialchars($welcomeMessage) . "</div>" : "") . "
                
                <div class='cards'>
                    <div class='card author'>
                        <h3>👨‍💼 Para Autores</h3>
                        <p>Gestiona tus libros, sigue tus estadísticas y conecta con lectores.</p>
                        <ul>
                            <li>Publicar nuevos libros</li>
                            <li>Gestionar tu catálogo</li>
                            <li>Ver estadísticas de préstamos</li>
                        </ul>
                        " . ($this->auth->isAuthor() ? 
                            '<a href="/author/dashboard" class="btn">Ir a mi Dashboard</a>' : 
                            '<a href="/register" class="btn">Registrarse como Autor</a>') . "
                    </div>
                    
                    <div class='card reader'>
                        <h3>👨‍🎓 Para Lectores</h3>
                        <p>Descubre nuevos libros, gestiona tus préstamos y expande tu conocimiento.</p>
                        <ul>
                            <li>Buscar en el catálogo</li>
                            <li>Gestionar préstamos</li>
                            <li>Ver historial de lectura</li>
                        </ul>
                        " . ($this->auth->isReader() ? 
                            '<a href="/reader/dashboard" class="btn btn-success">Ir a mi Dashboard</a>' : 
                            '<a href="/register" class="btn btn-success">Registrarse como Lector</a>') . "
                    </div>
                </div>
                
                <div class='auth-links'>
                    " . (!$this->auth->check() ? '
                        <a href="/login" class="btn">Iniciar Sesión</a>
                        <a href="/register" class="btn btn-success">Registrarse</a>
                    ' : '
                        <a href="/logout" class="btn btn-danger" onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();">Cerrar Sesión</a>
                        <form id="logout-form" method="POST" action="/logout" style="display: none;"></form>
                    ') . "
                </div>
                
                <div style='text-align: center; margin-top: 30px; color: #666;'>
                    <p><strong>Funcionalidades activas:</strong> Registro, Login, Dashboards por rol, CRUD para autores y sistema de préstamos para lectores</p>
                    <p><strong>Próximamente:</strong> Gestión de usuarios como Admin</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    public function testDB() {
        try {
            $db = Database::getInstance();
            
            // Probamos consultas básicas
            echo "<h1>Probando Base de Datos</h1>";
            
            // Verificar si existen tablas
            $tables = $db->fetchAll("SHOW TABLES");
            echo "<h2>Tablas en la base de datos:</h2>";
            echo "<ul>";
            foreach ($tables as $table) {
                $tableName = array_values($table)[0];
                echo "<li>{$tableName}</li>";
            }
            echo "</ul>";
            
            // Contar usuarios
            $usersCount = $db->fetch("SELECT COUNT(*) as count FROM users");
            echo "<p>Total de usuarios: " . $usersCount['count'] . "</p>";
            
            // Contar libros
            $booksCount = $db->fetch("SELECT COUNT(*) as count FROM books"); 
            echo "<p>Total de libros: " . $booksCount['count'] . "</p>";
            
            echo "<p><a href='/'>Volver al inicio</a></p>";
            
        } catch (Exception $e) {
            echo "<h2>Error: " . $e->getMessage() . "</h2>";
            echo "<p>Asegúrate de que:</p>";
            echo "<ul>";
            echo "<li>La base de datos 'biblioteca existe</li>";
            echo "<li>Las tablas están creadas (ejecuta database/schema.sql)</li>";
            echo "<li>El archivo .env tiene la configuración correcta</li>";
            echo "</ul>";
        }
    }
}
