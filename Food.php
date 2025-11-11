<?php
include "config.php";

class Food
{

    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($name, $category, $price)
    {
        $stmt = $this->conn->prepare("INSERT INTO foods (name, category, price) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $name, $category, $price);
        return $stmt->execute();
    }

    public function getAll()
    {
        $result = $this->conn->query("SELECT * FROM foods ORDER BY id DESC");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getItemById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM foods WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($name, $category, $price, $id)
    {
        $stmt = $this->conn->prepare("UPDATE foods SET name=?, category=?, price=? WHERE id=?");
        $stmt->bind_param("ssdi", $name, $category, $price, $id);
        return $stmt->execute();
    }
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM foods WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
