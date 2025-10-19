<?php
require_once __DIR__ . '/../core/bootstrap.php';

echo "<h1>Probando Sistema de Autenticación</h1>";

try {
    // Test 1: Verificar que las clases existen
    echo "<h2>1. Verificando clases...</h2>";
    
    $classes = [
        'Core\\Session',
        'Core\\Auth', 
        'Core\\Validator',
        'App\\Controllers\\AuthController',
        'App\\Models\\User'
    ];
    
    foreach ($classes as $class) {
        if (class_exists($class)) {
            echo "✅ $class existe<br>";
        } else {
            echo "❌ $class NO existe<br>";
        }
    }
    
    // Test 2: Verificar base de datos
    echo "<h2>2. Verificando base de datos...</h2>";
    $userModel = new App\Models\User();
    $users = $userModel->all();
    echo "✅ Usuarios en BD: " . count($users) . "<br>";
    
    // Test 3: Verificar sesión
    echo "<h2>3. Verificando sesión...</h2>";
    $session = new Core\Session();
    $session->set('test', 'valor_de_prueba');
    $testValue = $session->get('test');
    echo "✅ Sesión funciona: " . $testValue . "<br>";
    
    // Test 4: Verificar auth
    echo "<h2>4. Verificando autenticación...</h2>";
    $auth = new Core\Auth();
    echo "✅ Auth inicializado. Usuario logueado: " . ($auth->check() ? 'Sí' : 'No') . "<br>";
    
    echo "<h2 style='color: green;'>✅ ¡Todo cargado correctamente!</h2>";
    echo "<p><a href='/register'>Ir al registro</a> | <a href='/login'>Ir al login</a></p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ Error: " . $e->getMessage() . "</h2>";
    echo "<pre>";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString();
    echo "</pre>";
}