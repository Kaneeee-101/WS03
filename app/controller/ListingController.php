<?php

namespace App\Controller;

use Framework\Database;
use Framework\Validation;
use Framework\Session;
use Framework\Authorization;

class ListingController {

protected $db;

    public function __construct()
    {
         $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    public function index() 
    {
        $listings = $this->db->query("SELECT * FROM listings ORDER BY created_at DESC")->fetchAll();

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

          public function create()
    {
        loadView('listings/create', ['listing' => []]);
    }

    public function edit($params)
    {
        $id = $params['id'] ?? null;
        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", ['id' => $id])->fetch();

        if (!$listing) {
            errorController::notfound('Listing not found');
            return;
        }

        // Prevent editing listings owned by other users
        if (!Authorization::isOwner($listing->user_id)) {
            Session::setFlashMessage('error', "You cannot edit someone else's listing.");
            return redirect('/listing/' . $id);
        }

        loadView('listings/edit', ['listing' => $listing, 'errors' => []]);
    }

    public function store()
    {
        $allowedFields = ['title', 'description', 'salary', 'requirements', 'benefits', 'company', 'city', 'state', 'phone', 'email', 'tags'];

        $newListingData = array_intersect_key($_POST, array_flip($allowedFields));
        $newListingData['user_id'] = Session::get('user')['id'];
        $newListingData = array_map('sanitizeInput', $newListingData);

        $errors = [];

        if (!Validation::string($newListingData['title'] ?? '', 2, 255)) {
            $errors['title'] = 'Job title is required and must be between 2 and 255 characters.';
        }


        if (isset($newListingData['description']) && $newListingData['description'] !== '' && !Validation::string($newListingData['description'], 1, 2000)) {
            $errors['description'] = 'Job description must be valid text and not exceed 2000 characters.';
        }

        if (!Validation::string($newListingData['salary'] ?? '', 1, 255)) {
            $errors['salary'] = 'Annual salary is required.';
        }

        if (isset($newListingData['requirements']) && $newListingData['requirements'] !== '' && !Validation::string($newListingData['requirements'], 1, 1000)) {
            $errors['requirements'] = 'Requirements must be valid text.';
        }

        if (isset($newListingData['benefits']) && $newListingData['benefits'] !== '' && !Validation::string($newListingData['benefits'], 1, 1000)) {
            $errors['benefits'] = 'Benefits must be valid text.';
        }

        if (!Validation::string($newListingData['company'] ?? '', 2, 255)) {
            $errors['company'] = 'Company name is required and must be between 2 and 255 characters.';
        }

        if (!Validation::string($newListingData['city'] ?? '', 2, 255)) {
            $errors['city'] = 'City is required and must be between 2 and 255 characters.';
        }

        if (!Validation::string($newListingData['state'] ?? '', 2, 255)) {
            $errors['state'] = 'State is required and must be between 2 and 255 characters.';
        }

        if (!Validation::string($newListingData['phone'] ?? '', 7, 25)) {
            $errors['phone'] = 'Phone number is required and must be valid.';
        }

        if (empty($newListingData['email']) || !Validation::email($newListingData['email'])) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if (!empty($errors)) {
            loadView('listings/create', ['errors' => $errors, 'listing' => $newListingData]);
            return;
        }

        $fields = [];
        foreach ($newListingData as $field => $value) {
            $fields[] = $field;
        }
        $fields = implode(', ', $fields);

        $values = [];
        foreach ($newListingData as $field => $value) {
            if ($value === '') {
                $newListingData[$field] = null;
            }
            $values[] = ':' . $field;
        }
        $values = implode(', ', $values);

        $query = "INSERT INTO listings ({$fields}) VALUES ({$values})";
        $this->db->query($query, $newListingData);

        $listingId = $this->db->conn->lastInsertId();

        // Build a summary of the submitted, non-empty text fields for the flash message
        $summaryParts = [];
        foreach ($newListingData as $field => $value) {
            if ($value !== null && $value !== '') {
                $summaryParts[] = ucfirst($field) . ": " . $value;
            }
        }

        $summary = 'Listing created successfully';

        // Store the success message as a flash card, not a popup alert
        Session::setFlashMessage('success', $summary);

        redirect('/listing/' . $listingId);
    }
    public function destroy($params) {
        $id = $params['id'] ?? null;

        $params = ['id' => $id];
        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();

        if (!$listing) {
             errorController::notfound('Listing not found');
             return;
        }

        // Only allow the owner to delete; otherwise show an error alert and redirect
        if (!Authorization::isOwner($listing->user_id)) {
            Session::setFlashMessage('error', 'You are not authorized to delete this listing.');
            return redirect('/listing/' . $id);
        }
        $this->db->query("DELETE FROM listings WHERE id = :id", $params);

        Session::setFlashMessage('success', 'Listing deleted successfully');

        redirect('/listings');
    }

    public function update($params)
    {
        $id = $params['id'] ?? null;
        $allowedFields = ['title', 'description', 'salary', 'requirements', 'benefits', 'company', 'city', 'state', 'phone', 'email', 'tags'];

        $updateField = array_intersect_key($_POST, array_flip($allowedFields));
        $updateField = array_map('sanitizeInput', $updateField);

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", ['id' => $id])->fetch();
        if (!$listing) {
            errorController::notfound('Listing not found');
            return;
        }

        // Build SET clause and params only from submitted fields (do not include id in SET)
        $setParts = [];
        $paramsToBind = [];

        foreach ($updateField as $field => $value) {
            $setParts[] = "{$field} = :{$field}";
            $paramsToBind[$field] = $value;
        }

        if (empty($setParts)) {
            // Nothing to update
            Session::setFlashMessage('success', 'No changes detected');
            redirect('/listing/' . $id);
            return;
        }

        $updateFields = implode(', ', $setParts);
        $updateQuery = "UPDATE listings SET {$updateFields} WHERE id = :id";

        // bind id separately
        $paramsToBind['id'] = $id;

        $this->db->query($updateQuery, $paramsToBind);

        Session::setFlashMessage('success', 'Listing updated successfully');

        redirect('/listing/' . $id);
    }

    public function search()
    {
        $keywords = isset($_GET['keywords']) ? trim($_GET['keywords']) : '';
        $location = isset($_GET['location']) ? trim($_GET['location']) : '';

        $query = "SELECT * FROM listings WHERE (title LIKE :keywords1 OR description LIKE :keywords2 OR tags LIKE :keywords3 OR company LIKE :keywords4) AND (city LIKE :location1 OR state LIKE :location2)";

        $params = [
            'keywords1' => "%{$keywords}%",
            'keywords2' => "%{$keywords}%",
            'keywords3' => "%{$keywords}%",
            'keywords4' => "%{$keywords}%",
            'location1' => "%{$location}%",
            'location2' => "%{$location}%"
        ];

        $listing = $this->db->query($query, $params)->fetchAll();

        loadView('listings/index', ['listings' => $listing, 'keywords' => $keywords, 'location' => $location]);
    }
}