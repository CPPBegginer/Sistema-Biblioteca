<?php
namespace App\Models;

class Loan extends Model {
    protected $table = 'loans';

    public function getActiveLoansByUser($userId) {
        $sql = "SELECT l.*, b.title, b.isbn, u.name as author_name
                FROM {$this->table} l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON b.author_id = u.id
                WHERE l.user_id = ? AND l.status = 'active'
                ORDER BY l.due_date ASC";
        return $this->db->fetchAll($sql, [$userId]);
    }

    public function getLoanHistoryByUser($userId) {
        $sql = "SELECT l.*, b.title, b.isbn, u.name as author_name
                FROM {$this->table} l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON b.author_id = u.id
                WHERE l.user_id = ?
                ORDER BY l.loan_date DESC";
        return $this->db->fetchAll($sql, [$userId]);
    }

    public function createLoan($bookId, $userId, $loanDays = 14) {
        // Verificar si el libro está disponible
        $book = $this->db->fetch("SELECT * FROM books WHERE id = ? AND available = TRUE", [$bookId]);
        
        if (!$book) {
            throw new \Exception("El libro no está disponible para préstamo");
        }

        // Verificar si el usuario ya tiene este libro prestado
        $existingLoan = $this->db->fetch(
            "SELECT * FROM loans WHERE book_id = ? AND user_id = ? AND status = 'active'", 
            [$bookId, $userId]
        );
        
        if ($existingLoan) {
            throw new \Exception("Ya tienes este libro en préstamo");
        }

        // Verificar límite de préstamos (máximo 3 libros)
        $activeLoansCount = $this->db->fetch(
            "SELECT COUNT(*) as count FROM loans WHERE user_id = ? AND status = 'active'", 
            [$userId]
        );
        
        if ($activeLoansCount['count'] >= 3) {
            throw new \Exception("Has alcanzado el límite de 3 préstamos activos");
        }

        $data = [
            'book_id' => $bookId,
            'user_id' => $userId,
            'loan_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime("+{$loanDays} days")),
            'status' => 'active'
        ];

        // Crear el préstamo
        $loanId = $this->create($data);

        // Marcar libro como no disponible
        $this->db->query("UPDATE books SET available = FALSE WHERE id = ?", [$bookId]);

        return $loanId;
    }

    public function returnBook($loanId) {
        // Obtener información del préstamo
        $loan = $this->find($loanId);
        
        if (!$loan) {
            throw new \Exception("Préstamo no encontrado");
        }

        if ($loan['status'] !== 'active') {
            throw new \Exception("Este préstamo ya fue devuelto");
        }

        // Marcar libro como disponible
        $this->db->query("UPDATE books SET available = TRUE WHERE id = ?", [$loan['book_id']]);
        
        // Actualizar préstamo
        $data = [
            'return_date' => date('Y-m-d'),
            'status' => 'returned'
        ];
        
        // Verificar si está vencido
        if (strtotime($loan['due_date']) < strtotime(date('Y-m-d'))) {
            $data['status'] = 'overdue';
        }
        
        return $this->update($loanId, $data);
    }

    public function getOverdueLoans() {
        $sql = "SELECT l.*, b.title, u.name as user_name, u.email
                FROM {$this->table} l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON l.user_id = u.id
                WHERE l.status = 'active' AND l.due_date < CURDATE()";
        return $this->db->fetchAll($sql);
    }

    public function renewLoan($loanId, $additionalDays = 7) {
        $loan = $this->find($loanId);
        
        if (!$loan || $loan['status'] !== 'active') {
            throw new \Exception("No se puede renovar este préstamo");
        }

        // Verificar si ya está vencido
        if (strtotime($loan['due_date']) < strtotime(date('Y-m-d'))) {
            throw new \Exception("No se puede renovar un préstamo vencido");
        }

        // Renovar por días adicionales
        $newDueDate = date('Y-m-d', strtotime($loan['due_date'] . " +{$additionalDays} days"));
        
        return $this->update($loanId, [
            'due_date' => $newDueDate
        ]);
    }
}