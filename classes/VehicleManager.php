<?php
class VehicleManager {
    private $db;

    public function __construct($db) { $this->db = $db; }

    public function getUserVehicles($user_id) {
        $sql = "SELECT vehicles.*, cities.name AS city_name 
                FROM vehicles 
                LEFT JOIN cities ON vehicles.city_id = cities.id 
                WHERE user_id = ? ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVehicleById($vehicle_id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM vehicles WHERE id = ? AND user_id = ?");
        $stmt->execute([$vehicle_id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addVehicle($user_id, $brand, $model, $year, $price, $type, $vehicle_condition, $km, $fuel_type, $body_type, $transmission, $city_id) {
        $sql = "INSERT INTO vehicles (user_id, brand, model, year, price, type, vehicle_condition, km, fuel_type, body_type, transmission, city_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$user_id, $brand, $model, $year, $price, $type, $vehicle_condition, $km, $fuel_type, $body_type, $transmission, $city_id]);
        } catch (PDOException $e) { return false; }
    }

    public function updateVehicle($vehicle_id, $user_id, $brand, $model, $year, $price, $type, $vehicle_condition, $km, $fuel_type, $body_type, $transmission, $city_id) {
        $sql = "UPDATE vehicles SET brand=?, model=?, year=?, price=?, type=?, vehicle_condition=?, km=?, fuel_type=?, body_type=?, transmission=?, city_id=? 
                WHERE id = ? AND user_id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$brand, $model, $year, $price, $type, $vehicle_condition, $km, $fuel_type, $body_type, $transmission, $city_id, $vehicle_id, $user_id]);
        } catch (PDOException $e) { return false; }
    }

    public function deleteVehicle($vehicle_id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM vehicles WHERE id = ? AND user_id = ?");
        return $stmt->execute([$vehicle_id, $user_id]);
    }

    public function getMarketplaceVehicles($minPrice, $maxPrice, $type, $vehicle_condition, $fuel_type, $body_type, $transmission, $city_id, $sortOrder) {
        $sql = "SELECT vehicles.*, users.username AS owner_name, cities.name AS city_name 
                FROM vehicles 
                JOIN users ON vehicles.user_id = users.id 
                LEFT JOIN cities ON vehicles.city_id = cities.id
                WHERE 1=1";
        
        $params = [];

        if ($minPrice !== '' && is_numeric($minPrice)) { $sql .= " AND vehicles.price >= ?"; $params[] = $minPrice; }
        if ($maxPrice !== '' && is_numeric($maxPrice)) { $sql .= " AND vehicles.price <= ?"; $params[] = $maxPrice; }
        if ($type !== '' && $type !== 'Hepsi') { $sql .= " AND vehicles.type = ?"; $params[] = $type; }
        if ($vehicle_condition !== '' && $vehicle_condition !== 'Hepsi') { $sql .= " AND vehicles.vehicle_condition = ?"; $params[] = $vehicle_condition; }
        if ($fuel_type !== '' && $fuel_type !== 'Hepsi') { $sql .= " AND vehicles.fuel_type = ?"; $params[] = $fuel_type; }
        if ($body_type !== '' && $body_type !== 'Hepsi') { $sql .= " AND vehicles.body_type = ?"; $params[] = $body_type; }
        if ($transmission !== '' && $transmission !== 'Hepsi') { $sql .= " AND vehicles.transmission = ?"; $params[] = $transmission; }
        if ($city_id !== '' && $city_id !== 'Hepsi') { $sql .= " AND vehicles.city_id = ?"; $params[] = $city_id; }

        if ($sortOrder === 'asc') { $sql .= " ORDER BY vehicles.price ASC"; } 
        elseif ($sortOrder === 'desc') { $sql .= " ORDER BY vehicles.price DESC"; } 
        else { $sql .= " ORDER BY vehicles.id DESC"; }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>