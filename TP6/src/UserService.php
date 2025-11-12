<?php

namespace GitHubTest\TP6;

class UserService
{
    public function getUserName(int $userId): string
    {
        // Simulate fetching user from database
        $users = [
            1 => 'John Doe',
            2 => 'Jane Smith',
        ];

        return $users[$userId] ?? 'Unknown User';
    }

    public function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
