<?php
/**
 * Fungsi Database Helper
 * SIM-PTUN - Sistem Informasi Magang PTUN
 */

// Include database connection
require_once __DIR__ . '/../config/database.php';

/**
 * Execute Query dengan PDO (SELECT)
 * @param string $query SQL Query
 * @param array $params Parameters untuk prepared statement
 * @return array Result data
 */
function db_query($query, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Execute Query Single Row (SELECT)
 * @param string $query SQL Query
 * @param array $params Parameters
 * @return array Single row data
 */
function db_query_single($query, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Execute Query (INSERT, UPDATE, DELETE)
 * @param string $query SQL Query
 * @param array $params Parameters
 * @return bool Success status
 */
function db_execute($query, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($query);
        return $stmt->execute($params);
    } catch (PDOException $e) {
        error_log("Execute Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get Last Insert ID
 * @return int Last inserted ID
 */
function db_last_insert_id() {
    global $pdo;
    return $pdo->lastInsertId();
}

/**
 * Begin Transaction
 */
function db_begin_transaction() {
    global $pdo;
    return $pdo->beginTransaction();
}

/**
 * Commit Transaction
 */
function db_commit() {
    global $pdo;
    return $pdo->commit();
}

/**
 * Rollback Transaction
 */
function db_rollback() {
    global $pdo;
    return $pdo->rollBack();
}

/**
 * Count rows dari table
 * @param string $table Table name
 * @param string $where WHERE clause (optional)
 * @param array $params Parameters
 * @return int Count
 */
function db_count($table, $where = '', $params = []) {
    global $pdo;
    try {
        $query = "SELECT COUNT(*) as total FROM $table";
        if (!empty($where)) {
            $query .= " WHERE $where";
        }
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return (int)$result['total'];
    } catch (PDOException $e) {
        error_log("Count Error: " . $e->getMessage());
        return 0;
    }
}

/**
 * Insert data ke table
 * @param string $table Table name
 * @param array $data Associative array (column => value)
 * @return int Last insert ID atau false
 */
function db_insert($table, $data) {
    global $pdo;
    try {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $pdo->prepare($query);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        if ($stmt->execute()) {
            return $pdo->lastInsertId();
        }
        return false;
    } catch (PDOException $e) {
        error_log("Insert Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Update data di table
 * @param string $table Table name
 * @param array $data Data to update (column => value)
 * @param string $where WHERE clause
 * @param array $where_params WHERE parameters
 * @return bool Success status
 */
function db_update($table, $data, $where, $where_params = []) {
    global $pdo;
    try {
        $set_clause = [];
        foreach (array_keys($data) as $key) {
            $set_clause[] = "$key = :$key";
        }
        $set_clause = implode(', ', $set_clause);
        
        $query = "UPDATE $table SET $set_clause WHERE $where";
        $stmt = $pdo->prepare($query);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        foreach ($where_params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Update Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete data dari table
 * @param string $table Table name
 * @param string $where WHERE clause
 * @param array $params Parameters
 * @return bool Success status
 */
function db_delete($table, $where, $params = []) {
    global $pdo;
    try {
        $query = "DELETE FROM $table WHERE $where";
        $stmt = $pdo->prepare($query);
        return $stmt->execute($params);
    } catch (PDOException $e) {
        error_log("Delete Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if record exists
 * @param string $table Table name
 * @param string $where WHERE clause
 * @param array $params Parameters
 * @return bool Exists status
 */
function db_exists($table, $where, $params = []) {
    return db_count($table, $where, $params) > 0;
}

/**
 * Get data dengan pagination
 * @param string $table Table name
 * @param int $page Current page
 * @param int $per_page Items per page
 * @param string $where WHERE clause (optional)
 * @param array $params Parameters
 * @param string $order_by ORDER BY clause (optional)
 * @return array Data and pagination info
 */
function db_paginate($table, $page = 1, $per_page = 10, $where = '', $params = [], $order_by = 'id DESC') {
    global $pdo;
    try {
        // Count total records
        $total = db_count($table, $where, $params);
        $total_pages = ceil($total / $per_page);
        $offset = ($page - 1) * $per_page;
        
        // Get data
        $query = "SELECT * FROM $table";
        if (!empty($where)) {
            $query .= " WHERE $where";
        }
        $query .= " ORDER BY $order_by LIMIT $per_page OFFSET $offset";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $per_page,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'has_next' => $page < $total_pages,
            'has_prev' => $page > 1
        ];
    } catch (PDOException $e) {
        error_log("Paginate Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Sanitize input untuk mencegah SQL injection
 * @param mixed $data Input data
 * @return mixed Sanitized data
 */
function db_sanitize($data) {
    if (is_array($data)) {
        return array_map('db_sanitize', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    return $data;
}

/**
 * Escape string untuk LIKE query
 * @param string $string String to escape
 * @return string Escaped string
 */
function db_like_escape($string) {
    return str_replace(['%', '_'], ['\%', '\_'], $string);
}

/**
 * Get table columns
 * @param string $table Table name
 * @return array Column names
 */
function db_get_columns($table) {
    global $pdo;
    try {
        $query = "DESCRIBE $table";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return $columns;
    } catch (PDOException $e) {
        error_log("Get Columns Error: " . $e->getMessage());
        return [];
    }
}
?>