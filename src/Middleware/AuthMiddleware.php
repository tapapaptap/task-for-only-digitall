<?php

class AuthMiddleware
{
    public static function handle(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /index.php');
            exit;
        }
    }
}