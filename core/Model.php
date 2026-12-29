<?php
require_once __DIR__ . '/../config/connect.php';
abstract class Model {
    protected PDO $db;
    public function __construct() { $this->db = db(); }
}
