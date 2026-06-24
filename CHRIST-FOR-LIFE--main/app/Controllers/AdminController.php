<?php
namespace App\Controllers;

class AdminController
{
    public function dashboard()
    {
        include __DIR__ . '/../../admin/dashboard.php';
    }
}
