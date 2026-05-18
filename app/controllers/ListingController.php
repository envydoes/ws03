<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Session;
use Framework\Middleware\Authorize;

class ListingController {
    protected $db;

    public function __construct() {
        $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    public function index() {
        $listings = $this->db->Query("SELECT * FROM listings")->fetchAll();

        loadView('listings/index', [
            'listings' => $listings
        ]);
    }

    public function create() {
        loadView('listings/create');
    }

    public function show($params = []) {
        $id = $params['id'] ?? null;

        if (!$id) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        $queryParams = [':id' => $id];
        $listing = $this->db->Query("SELECT * FROM listings WHERE id = :id", $queryParams)->fetch();

        // Check if listing exists
        if (!$listing) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        loadView('listings/show', [
            'listing' => $listing
        ]);
    }

    public function store() {
        // Start session for flash messages
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Validate required fields
        $requiredFields = ['title', 'description', 'salary', 'company', 'city', 'email'];
        $errors = [];
        
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field] ?? '')) {
                $errors[] = ucfirst($field) . ' is required';
            }
        }

        if (!empty($errors)) {
            loadView('listings/create', ['errors' => $errors]);
            return;
        }

        // Prepare data for insertion
        $data = [
            ':title' => sanitize($_POST['title']),
            ':description' => sanitize($_POST['description']),
            ':salary' => sanitize($_POST['salary']),
            ':requirements' => sanitize($_POST['requirements'] ?? ''),
            ':benefits' => sanitize($_POST['benefits'] ?? ''),
            ':company' => sanitize($_POST['company']),
            ':address' => sanitize($_POST['address'] ?? ''),
            ':city' => sanitize($_POST['city']),
            ':state' => sanitize($_POST['state'] ?? ''),
            ':phone' => sanitize($_POST['phone'] ?? ''),
            ':email' => sanitize($_POST['email']),
            ':tags' => sanitize($_POST['tags'] ?? ''),
            ':location_type' => sanitize($_POST['location_type'] ?? 'Local')
        ];

        // Insert into database
        $result = $this->db->Query(
            "INSERT INTO listings (title, description, salary, requirements, benefits, company, address, city, state, phone, email, tags, location_type) 
             VALUES (:title, :description, :salary, :requirements, :benefits, :company, :address, :city, :state, :phone, :email, :tags, :location_type)",
            $data
        );

        if ($result) {
            $_SESSION['success_message'] = 'Job listing created successfully!';
            redirect('/listings');
        } else {
            loadView('listings/create', ['errors' => ['Failed to create listing']]);
        }
    }

    public function edit($params = []) {
        $id = $params['id'] ?? null;

        if (!$id) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        $queryParams = [':id' => $id];
        $listing = $this->db->Query("SELECT * FROM listings WHERE id = :id", $queryParams)->fetch();

        if (!$listing) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        // Check authorization - only owner can edit
        $authorize = new Authorize();
        if (!$authorize->isOwner($listing, Session::get('user'))) {
            $_SESSION['error_message'] = 'You are not authorized to edit this listing.';
            redirect('/listing/' . $id);
            return;
        }

        loadView('listings/edit', [
            'listing' => $listing
        ]);
    }

    public function update($params = []) {
        // Start session for flash messages
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id = $params['id'] ?? null;

        if (!$id) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        // Verify listing exists
        $existingListing = $this->db->Query("SELECT * FROM listings WHERE id = :id", [':id' => $id])->fetch();
        if (!$existingListing) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        // Check authorization - only owner can update
        $authorize = new Authorize();
        if (!$authorize->isOwner($existingListing, Session::get('user'))) {
            $_SESSION['error_message'] = 'You are not authorized to update this listing.';
            redirect('/listing/' . $id);
            return;
        }

        // Validate required fields
        $requiredFields = ['title', 'description', 'salary', 'company', 'city', 'email'];
        $errors = [];
        
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field] ?? '')) {
                $errors[] = ucfirst($field) . ' is required';
            }
        }

        if (!empty($errors)) {
            loadView('listings/edit', ['listing' => $existingListing, 'errors' => $errors]);
            return;
        }

        // Prepare and sanitize data for update
        $data = [
            ':id' => $id,
            ':title' => sanitize($_POST['title']),
            ':description' => sanitize($_POST['description']),
            ':salary' => sanitize($_POST['salary']),
            ':requirements' => sanitize($_POST['requirements'] ?? ''),
            ':benefits' => sanitize($_POST['benefits'] ?? ''),
            ':company' => sanitize($_POST['company']),
            ':address' => sanitize($_POST['address'] ?? ''),
            ':city' => sanitize($_POST['city']),
            ':state' => sanitize($_POST['state'] ?? ''),
            ':phone' => sanitize($_POST['phone'] ?? ''),
            ':email' => sanitize($_POST['email']),
            ':tags' => sanitize($_POST['tags'] ?? ''),
            ':location_type' => sanitize($_POST['location_type'] ?? 'Local')
        ];

        // Update database
        $result = $this->db->Query(
            "UPDATE listings SET title = :title, description = :description, salary = :salary, requirements = :requirements, benefits = :benefits, company = :company, address = :address, city = :city, state = :state, phone = :phone, email = :email, tags = :tags, location_type = :location_type WHERE id = :id",
            $data
        );

        if ($result) {
            $_SESSION['success_message'] = 'Job listing updated successfully!';
            redirect('/listing/' . $id);
        } else {
            loadView('listings/edit', ['listing' => $existingListing, 'errors' => ['Failed to update listing']]);
        }
    }

    public function destroy($params = []) {
        // Start session for flash messages
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id = $params['id'] ?? null;

        if (!$id) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        // Verify listing exists
        $listing = $this->db->Query("SELECT * FROM listings WHERE id = :id", [':id' => $id])->fetch();
        if (!$listing) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        // Check authorization - only owner can delete
        $authorize = new Authorize();
        if (!$authorize->isOwner($listing, Session::get('user'))) {
            $_SESSION['error_message'] = 'You are not authorized to delete this listing.';
            redirect('/listing/' . $id);
            return;
        }

        // Delete the listing
        $result = $this->db->Query("DELETE FROM listings WHERE id = :id", [':id' => $id]);

        if ($result) {
            $_SESSION['success_message'] = 'Job listing deleted successfully!';
            redirect('/listings');
        } else {
            \App\Controllers\ErrorController::notFound('Failed to delete listing');
        }
    }

    /**
     * Search listings by keyword and location
     */
    public function search() {
        $keywords = isset($_GET['keywords']) ? trim($_GET['keywords']) : '';
        $location = isset($_GET['location']) ? trim($_GET['location']) : '';
        
        $params = [];
        $query = "SELECT * FROM listings WHERE 1=1";
        
        if (!empty($keywords)) {
            $keywords_param = '%' . $keywords . '%';
            $query .= " AND (title LIKE :keywords OR description LIKE :keywords OR tags LIKE :keywords OR company LIKE :keywords)";
            $params[':keywords'] = $keywords_param;
        }
        
        if (!empty($location)) {
            $location_param = '%' . $location . '%';
            $query .= " AND (city LIKE :location OR state LIKE :location)";
            $params[':location'] = $location_param;
        }
        
        $listings = $this->db->Query($query, $params)->fetchAll();
        
        loadView('listings/index', [
            'listings' => $listings,
            'keywords' => $keywords,
            'location' => $location
        ]);
    }
}
?>
