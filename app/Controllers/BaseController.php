<?php

namespace App\Controllers;

class BaseController
{
    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('index.php?action=login');
        }
    }
}
