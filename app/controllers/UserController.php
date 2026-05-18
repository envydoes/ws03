<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;
use Framework\Session;

class UserController
{
    protected $db;

    public function __construct()
    {
        $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    // Show login page
    public function showLogin()
    {
        loadView('users/login');
    }

    // Handle login form submission
    public function login()
    {
        // Get form data
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Initialize errors array
        $errors = [];

        // Validate email
        if (!Validation::email($email)) {
            $errors['email'] = 'Please enter a valid email address';
        }

        // Validate password
        if (!Validation::string($password, 6, 50)) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        // If there are errors, show them
        if (!empty($errors)) {
            loadView('users/login', [
                'errors' => $errors,
                'user' => [
                    'email' => $email
                ]
            ]);
            exit;
        }

        // Check if email exists
        $params = ['email' => $email];
        $query = 'SELECT * FROM users WHERE email = :email';
        $user = $this->db->Query($query, $params)->fetch();

        // If user doesn't exist or password is incorrect
        if (!$user || !password_verify($password, $user->password)) {
            $errors['email'] = 'Incorrect credentials';
            loadView('users/login', [
                'errors' => $errors,
                'user' => [
                    'email' => $email
                ]
            ]);
            exit;
        }

        // Password verified - set user session
        Session::set('user', [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'city' => $user->city,
            'state' => $user->state
        ]);

        // Redirect to home
        redirect('/');
    }

    // Show registration/create page
    public function showCreate()
    {
        loadView('users/create');
    }

    // Store user to database
    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Get form data
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $city = $_POST['city'] ?? '';
        $state = $_POST['state'] ?? '';
        $password = $_POST['password'] ?? '';
        $password_confirmation = $_POST['password_confirmation'] ?? '';

        // Initialize errors array
        $errors = [];

        // Check if email already exists
        $check_query = 'SELECT * FROM users WHERE email = :email';
        $existing_user = $this->db->query($check_query, ['email' => $email])->fetch();
        
        if ($existing_user) {
            $errors['email'] = 'That email already exists';
        }

        // Validate email
        if (!Validation::email($email)) {
            $errors['email'] = 'Please enter a valid email address';
        }

        // Validate name
        if (!Validation::string($name, 2, 50)) {
            $errors['name'] = 'Name must be between 2 and 50 characters';
        }

        // Validate password
        if (!Validation::string($password, 6)) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        // Validate password confirmation matches
        if (!Validation::match($password, $password_confirmation)) {
            $errors['password_confirmation'] = 'Passwords do not match';
        }

        // If there are errors, show them
        if (!empty($errors)) {
            loadView('users/create', [
                'errors' => $errors,
                'user' => [
                    'name' => $name,
                    'email' => $email,
                    'city' => $city,
                    'state' => $state
                ]
            ]);
            exit;
        }

        // If validation passed, sanitize and insert into database
        $user_data = [
            'name' => sanitize($name),
            'email' => sanitize($email),
            'city' => sanitize($city),
            'state' => sanitize($state),
            'password' => password_hash($password, PASSWORD_BCRYPT)
        ];

        // Insert query
        $query = 'INSERT INTO users (name, email, city, state, password) VALUES (:name, :email, :city, :state, :password)';
        
        $this->db->query($query, $user_data);

        // Get the newly inserted user ID
        $user_id = $this->db->conn->lastInsertId();

        // Store user data in session
        Session::set('user', [
            'user_id' => $user_id,
            'name' => $name,
            'email' => $email,
            'city' => $city,
            'state' => $state
        ]);

        // Redirect to home
        redirect('/');
    }

    // Handle user logout
    public function logout()
    {
        // Get cookie params
        $params = session_get_cookie_params();
        
        // Destroy the session cookie
        setcookie(
            'PHPSESSID',
            '',
            time() - 86400,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );

        // Clear all session data
        Session::clearAll();

        // Redirect to home
        redirect('/');
    }
}
