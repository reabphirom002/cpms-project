<?php
class User
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function findUserByUsername($username)
    {
        $this->db->query('SELECT * FROM users WHERE username = :username');
        $this->db->bind(':username', $username);
        $row = $this->db->single();
        return ($this->db->rowCount() > 0) ? $row : false;
    }

    public function findUserByEmail($email)
    {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        $row = $this->db->single();
        return ($this->db->rowCount() > 0) ? $row : false;
    }

    public function register($data)
    {
        $this->db->query('INSERT INTO users (full_name, username, email, password, role) VALUES(:full_name, :username, :email, :password, :role)');
        $this->db->bind(':full_name', $data['full_name']);
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':role', 'admin'); // Everyone who registers is an admin
        return $this->db->execute();
    }

    public function login($username, $password)
    {
        $row = $this->findUserByUsername($username);
        if ($row === false) {
            return false;
        }
        $hashed_password = $row['password'];
        return password_verify($password, $hashed_password) ? $row : false;
    }

    // --- DASHBOARD METHODS ---

    /**
     * Counts the total number of users in the database.
     * @return int
     */
    public function getTotalUsersCount()
    {
        $this->db->query('SELECT COUNT(*) as count FROM users');
        $row = $this->db->single();
        return $row['count'] ?? 0;
    }
}
