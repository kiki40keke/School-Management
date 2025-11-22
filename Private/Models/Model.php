<?php

namespace App\Models;

use PDO;
use PDOStatement;
use stdClass;
use Exception;
use App\Lib\DatabaseConnection;

abstract class Model
{
    protected DatabaseConnection $db;

    public function __construct(DatabaseConnection $db)
    {
        $this->db = $db;
    }

    private function executeQuery(string $query, array $param = []) 
    {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare($query);
        $stmt->execute($param);
        return $stmt;
    }

    protected function selectOne(string $query, array $param = [])
    {
        $stmt = $this->executeQuery($query, $param);
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return ($result !== false) ? $result : null;
    }

    /**
     * Excecute tous les requetes CREATE UPDATE DELETE
     * @throws Exception
     */
    protected function executeCUD(string $query, array $param = [])
    {
        $queryType = strtoupper(explode(' ', trim($query))[0]);
    
        switch ($queryType) {
            case 'INSERT':
            case 'DELETE':
                $stmt = $this->executeQuery($query, $param);
                return $stmt->rowCount() > 0;
            case 'UPDATE':
                $stmt = $this->executeQuery($query, $param);
                return $stmt !== false;
            default:
                throw new Exception("Unsupported query type: $queryType");
        }
    }
    
    
    
    public function selectAll(string $query, array $param = []): array
    {
        $stmt = $this->executeQuery($query, $param);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function countRows(string $query, array $param = []): int
    {
        $stmt = $this->executeQuery($query, $param);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['count'];
    }
}
