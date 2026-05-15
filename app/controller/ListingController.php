<?php

namespace App\Controller;

use Framework\Database;

class ListingController {

protected $db;

    public function __construct()
    {
         $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    public function index() {
      
        $listings = $this->db->query("SELECT * FROM listings LIMIT 6")->fetchAll();

        loadView('listings/index', ['listings' => $listings]);
    }

    public function show($params) {
        $id = $params['id'] ?? null;

        $params = ['id' => $id];

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", ['id' => $id])->fetch();
        if (!$listing) {
             errorController::notfound('Listing not found');
             return;
        }

        loadView('listings/show', ['listing' => $listing]);
    }

    public function create() {
        loadView('listings/create'); // FIX: was 'listing/create' (missing 's')
    }
}