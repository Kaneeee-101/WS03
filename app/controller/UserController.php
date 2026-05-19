<?php

namespace App\Controller;

use Framework\Database;
use Framework\Validation;
use Framework\Session;


class UserController {

    protected $db;

    public function __construct()
    {
         $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    public function create($params = [])
    {
        loadView('users/create', ['user' => [], 'errors' => []]);
    }

    public function login($params = [])
    {
        loadView('users/login', ['user' => [], 'errors' => []]);
    }
   public function store($params = [])
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $city = $_POST['city'] ?? '';
        $state = $_POST['state'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        $errors = [];

        if (!Validation::email($email)) {
            $errors['email'] = 'please enter a valid email address.';
        }
    if (!Validation::string($name, 2, 255)) {
        $errors['name'] = 'Name must be between 2 and 255 characters.';
    }

    if (!Validation::string($city, 2, 255)) {
        $errors['city'] = 'City must be between 2 and 255 characters.';
    }

    if (!Validation::string($state, 2, 255)) {
        $errors['state'] = 'State must be between 2 and 255 characters.';
    }

    if (!Validation::password($password)) {
        $errors['password'] = 'Password must be at least 8 characters long.';
    }

    if ($password !== $passwordConfirmation) {
        $errors['passwordConfirmation'] = 'Passwords do not match.';
    }

    
    if (!empty($errors)) {
        loadView('users/create', [
            'errors' => $errors,
            'user' => compact('name', 'email', 'city', 'state')
        ]);
        exit;
    }
    $params =[
        'email' => $email,
    ];
    $user = $this->db->query('SELECT * FROM users WHERE email = :email', $params)->fetch();
    if ($user) {
        $errors['email'] = 'Email is already exists.';
        loadView('users/create', [
            'errors' => $errors,
            'user' => compact('name', 'email', 'city', 'state')
        ]);
        exit;
    }

    $params = [
        'name' => $name,
        'email' => $email,
        'city' => $city,
        'state' => $state,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ];
    $this->db->query('INSERT INTO users (name, email, city, state, password) VALUES (:name, :email, :city, :state, :password)', $params);
    
    $_SESSION['success_message'] = 'Registration successful.';

$userID = $this->db->conn->lastInsertId();
Session::set('user', [
    'id' => $userID,
    'name' => $name,
    'email' => $email,
    'city' => $city,
    'state' => $state
    ]);

    redirect('/');
    }

    Public function logout()
    {
        Session::clear('user');
        $params = session_get_cookie_params();
       session_get_cookie_params();
       Setcookie('PHPSESSID', '', time() - 86400, $params['path'], $params['domain']);
       
       redirect('/');
    }

    public function authenticate()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];

        if ($email === '' || !Validation::email($email)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($password === '' || !Validation::password($password)) {
            $errors['password'] = 'Password must be at least 8 characters long.';
        }

        if (!empty($errors)) {
            loadView('users/login', [
                'errors' => $errors,
                'user' => ['email' => $email],
            ]);
            exit;
        }

        $user = $this->db->query('SELECT * FROM users WHERE email = :email', ['email' => $email])->fetch();
        $storedPassword = $user->password ?? null;
        $validCredentials = false;

        if ($user) {
            if (is_string($storedPassword) && password_verify($password, $storedPassword)) {
                $validCredentials = true;
            } elseif ($password === $storedPassword) {
                // Support existing plaintext passwords if present in the database.
                $validCredentials = true;
            }
        }

        if (!$validCredentials) {
            $errors['credentials'] = 'Invalid credentials.';
            loadView('users/login', [
                'errors' => $errors,
                'user' => ['email' => $email],
            ]);
            exit;
        }

        Session::set('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'city' => $user->city,
            'state' => $user->state
        ]);

        redirect('/');
    }

}