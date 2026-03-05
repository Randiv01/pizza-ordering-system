<?php

namespace App\Controllers\Pages;

use App\Controllers\BaseController;
use App\Models\PizzaModel;

class Shop extends BaseController
{
    public function index()
    {
        $model = new PizzaModel();
        $data['pizzas'] = $model->findAll();

        return view('shop', $data);
    }

    public function testDB()
    {
        $db = \Config\Database::connect();
        try {
            if ($db->connect()) {
                echo "Database connection successful!<br>";
                echo "Database Name: " . $db->getDatabase();
            }
        } catch (\Throwable $e) {
            echo "Database connection failed!<br>";
            echo "Error: " . $e->getMessage();
        }
    }
}
