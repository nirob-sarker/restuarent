<?php
    require_once('database.php');

    function getAllTables(){
        global $conn;
        $sql = "SELECT * FROM tables ORDER BY table_number ASC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getTableById($id){
        global $conn;
        $sql = "SELECT * FROM tables WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function getAvailableTables(){
        global $conn;
        $sql = "SELECT * FROM tables WHERE status = 'available' ORDER BY table_number ASC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function addTable($table_number, $capacity, $status, $location){
        global $conn;
        $sql = "INSERT INTO tables (table_number, capacity, status, location) 
                VALUES ($table_number, $capacity, '$status', '$location')";
        return mysqli_query($conn, $sql);
    }

    function updateTable($id, $table_number, $capacity, $status, $location){
        global $conn;
        $sql = "UPDATE tables SET table_number=$table_number, capacity=$capacity, status='$status', location='$location' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function updateTableStatus($id, $status){
        global $conn;
        $sql = "UPDATE tables SET status='$status' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function deleteTable($id){
        global $conn;
        $sql = "DELETE FROM tables WHERE id = $id";
        return mysqli_query($conn, $sql);
    }

    function getTotalTables(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM tables";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    function getTablesByStatus($status){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM tables WHERE status = '$status'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
?>
