<?php

namespace App\Controllers;

use Core\Auth;
use Core\Session;
use Core\Validator;

class AuthController
{
    protected $auth;
    protected $session;

    public function __construct()
    {
        $this->auth = new Auth();
        $this->session = new Session();
    }

    public function showLogin()
    {
        $middleware = new \Core\Middleware();
        $middleware->guest();
        // Si ya está logueado, redirigir al dashboard apropiado
        if ($this->auth->check()) {
            $this->redirectToDashboard();
        }

        view('auth/login', [
            'error' => $this->session->getFlash('error'),
            'email' => $this->session->getFlash('email')
        ]);
    }

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validaciones básicas
        if (empty($email) || empty($password)) {
            $this->session->setFlash('error', 'Email y contraseña son requeridos');
            $this->session->setFlash('email', $email);
            redirect('/login');
        }

        if ($this->auth->attempt($email, $password)) {
            $this->session->setFlash('success', '¡Bienvenido de vuelta!');
            $this->redirectToDashboard();
        } else {
            $this->session->setFlash('error', 'Credenciales incorrectas');
            $this->session->setFlash('email', $email);
            redirect('/login');
        }
    }

    public function showRegister()
    {
        $middleware = new \Core\Middleware();
        $middleware->guest();
        if ($this->auth->check()) {
            $this->redirectToDashboard();
        }

        view('auth/register', [
            'errors' => $this->session->getFlash('errors') ?? [],
            'old' => $this->session->getFlash('old') ?? []
        ]);
    }

    public function register()
    {
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'role' => $_POST['role'] ?? 'reader'
        ];

        // Validaciones
        $errors = $this->validateRegistration($data);

        if (!empty($errors)) {
            $this->session->setFlash('errors', $errors);
            $this->session->setFlash('old', $data);
            redirect('/register');
        }

        // Registrar usuario
        if ($this->auth->register($data)) {
            $this->session->setFlash('success', '¡Registro exitoso! Bienvenido a la biblioteca');
            $this->redirectToDashboard();
        } else {
            $this->session->setFlash('error', 'Error al crear la cuenta. Intenta nuevamente.');
            redirect('/register');
        }
    }

    public function logout()
    {
        $this->auth->logout();
        $this->session->setFlash('success', 'Sesión cerrada correctamente');
        redirect('/');
    }

    private function validateRegistration($data)
    {
        $errors = [];

        // Validar nombre
        if (empty($data['name'])) {
            $errors['name'] = 'El nombre es requerido';
        } elseif (strlen($data['name']) < 2) {
            $errors['name'] = 'El nombre debe tener al menos 2 caracteres';
        }

        // Validar email
        if (empty($data['email'])) {
            $errors['email'] = 'El email es requerido';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El email no es válido';
        } elseif ($this->auth->verifyEmail($data['email'])) {
            $errors['email'] = 'Este email ya está registrado';
        }

        // Validar contraseña
        if (empty($data['password'])) {
            $errors['password'] = 'La contraseña es requerida';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'La contraseña debe tener al menos 6 caracteres';
        }

        // Validar rol
        $allowedRoles = ['author', 'reader'];
        if (!in_array($data['role'], $allowedRoles)) {
            $errors['role'] = 'Rol no válido';
        }

        return $errors;
    }

    private function redirectToDashboard()
    {
        if ($this->auth->isAuthor()) {
            header('Location: /author/dashboard');
            exit;
        } elseif ($this->auth->isReader()) {
            header('Location: /reader/dashboard');
            exit;
        } else {
            header('Location: /');
            exit;
        }
    }
}
