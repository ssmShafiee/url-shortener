<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Url
{
private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(string $originalUrl, string $shortCode, ?string $expiresAt = null): int
    {
        $query = "INSERT INTO urls (original_url, short_code, expires_at)
                  VALUES (:original_url, :short_code, :expires_at)";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':original_url' => $originalUrl,
            ':short_code'   => $shortCode,
            ':expires_at'   => $expiresAt
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function findByShortCode(string $shortCode): ?array
    {
        $query = "SELECT * FROM urls WHERE short_code = :short_code LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':short_code' => $shortCode]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function incrementClicks(int $id): void
    {
        $query = "UPDATE urls SET clicks = clicks + 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
    }

    public function listAll(): array
    {
        $query = "SELECT id, original_url, short_code, clicks, created_at, expires_at 
                FROM urls ORDER BY created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }

    public function deleteById(int $id): bool
    {
        $query = "DELETE FROM urls WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    //check for unique shortCode
    public function existsShortCode(string $shortCode): bool
    {
        $query = "SELECT 1 FROM urls WHERE short_code = :short_code LIMIT 1"
        $stmt = $this->db->prepare($query);
        $stmt->execute([':short_code' => $shortCode]);
        return (bool)$stmt->fetchColumn();
    }
}
