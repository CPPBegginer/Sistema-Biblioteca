<?php

namespace App\Models;

class Book extends Model
{
    protected $table = 'books';

    public function getAvailableBooks()
    {
        $sql = "SELECT b.*, u.name as author_name 
                FROM {$this->table} b 
                JOIN users u ON b.author_id = u.id 
                WHERE b.available = TRUE";
        return $this->db->fetchAll($sql);
    }

    public function getBooksByAuthor($authorId)
    {
        $sql = "SELECT b.*, 
                       (SELECT COUNT(*) FROM loans WHERE book_id = b.id AND status = 'active') as active_loans
                FROM {$this->table} b 
                WHERE b.author_id = ? 
                ORDER BY b.created_at DESC";
        return $this->db->fetchAll($sql, [$authorId]);
    }

    public function searchBooks($query)
    {
        $sql = "SELECT b.*, u.name as author_name 
                FROM {$this->table} b 
                JOIN users u ON b.author_id = u.id 
                WHERE b.title LIKE ? OR b.description LIKE ? OR u.name LIKE ?";
        $searchTerm = "%{$query}%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm]);
    }

    public function createBook($data)
    {
        return $this->create($data);
    }

    public function updateBook($id, $data)
    {
        return $this->update($id, $data);
    }

    public function deleteBook($id)
    {
        // Verificar si el libro tiene préstamos activos
        $activeLoans = $this->db->fetch(
            "SELECT COUNT(*) as count FROM loans WHERE book_id = ? AND status = 'active'",
            [$id]
        );

        if ($activeLoans['count'] > 0) {
            throw new \Exception("No se puede eliminar el libro porque tiene préstamos activos");
        }

        return $this->delete($id);
    }

    public function findWithAuthor($bookId)
    {
        $sql = "SELECT b.*, u.name as author_name, u.email as author_email
                FROM {$this->table} b 
                JOIN users u ON b.author_id = u.id 
                WHERE b.id = ?";
        return $this->db->fetch($sql, [$bookId]);
    }

    public function getBooksForReaders($search = '')
    {
        $sql = "SELECT b.*, u.name as author_name 
            FROM {$this->table} b 
            JOIN users u ON b.author_id = u.id 
            WHERE b.available = TRUE";

        $params = [];

        if (!empty($search)) {
            $sql .= " AND (b.title LIKE ? OR b.description LIKE ? OR u.name LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }

        $sql .= " ORDER BY b.title ASC";

        return $this->db->fetchAll($sql, $params);
    }

    public function getBookDetails($bookId)
    {
        $sql = "SELECT b.*, u.name as author_name, u.email as author_email,
                   (SELECT COUNT(*) FROM loans WHERE book_id = b.id) as total_loans
            FROM {$this->table} b 
            JOIN users u ON b.author_id = u.id 
            WHERE b.id = ?";
        return $this->db->fetch($sql, [$bookId]);
    }
}
