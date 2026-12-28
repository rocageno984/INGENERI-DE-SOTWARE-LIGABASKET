<?php

class User {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Register user (always defaults to 'usuario')
    public function register($data) {
        $this->db->query('INSERT INTO usuarios (nombre, correo_electronico, contrasena, rol) VALUES (:nombre, :email, :password, :rol)');
        // Bind values
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':rol', $data['rol'] ?? 'usuario');

        // Execute
        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Get user by ID
    public function getUserById($id) {
        $this->db->query('SELECT * FROM usuarios WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Login User
    public function login($email, $password) {
        $this->db->query('SELECT * FROM usuarios WHERE correo_electronico = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if($row){
            $hashed_password = $row->contrasena;
            if (password_verify($password, $hashed_password)) {
                return $row;
            }
        }
        return false;
    }

    // Find user by email
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM usuarios WHERE correo_electronico = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if ($this->db->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }
}
