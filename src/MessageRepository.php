<?php
declare(strict_types=1);
namespace App;

use PDO;

final class MessageRepository
{
    public function __construct(private PDO $pdo) {}

    public function save(array $message): void
    {
        $statement = $this->pdo->prepare('INSERT INTO messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)');
        $statement->execute([
            'name' => $message['name'], 'email' => $message['email'],
            'subject' => $message['subject'], 'message' => $message['message'],
        ]);
    }

    public function all(): array
    {
        return $this->pdo->query('SELECT id, name, email, subject, message, created_at FROM messages ORDER BY id DESC')->fetchAll();
    }
}
