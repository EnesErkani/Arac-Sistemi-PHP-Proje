<?php
class Auth {
    private $db;

    public function __construct($db) { $this->db = $db; }

    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // Oturum sabitleme (session fixation) saldırısına karşı
            $_SESSION['user_id'] = $user['id'];
            return true;
        }
        return false;
    }

    public function register($username, $password) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            return $stmt->execute([$username, $hashed_password]);
        } catch(PDOException $e) { return false; }
    }

    public function getUserData($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($user_id, $username, $email, $phone, $city_id) {
        try {
            $city_id = empty($city_id) ? null : $city_id;
            $stmt = $this->db->prepare("UPDATE users SET username = ?, email = ?, phone = ?, city_id = ? WHERE id = ?");
            return $stmt->execute([$username, $email, $phone, $city_id, $user_id]);
        } catch(PDOException $e) { return false; }
    }

    public function updatePassword($user_id, $old_password, $new_password) {
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($old_password, $user['password'])) {
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            return $update_stmt->execute([$new_hash, $user_id]);
        }
        return false;
    }
}
?>