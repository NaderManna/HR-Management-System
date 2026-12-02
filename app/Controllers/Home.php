<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Home extends Controller
{
    public function index()
    {
        $db = Database::connect();

        if ($db->connect()) {
            return "Database connected successfully!";
        }

        return "Database connection failed.";
    }
}