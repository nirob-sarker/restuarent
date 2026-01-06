<?php
    require_once('database.php');

    function getAllReservations(){
        global $conn;
        $sql = "SELECT reservations.*, tables.table_number, customers.name as customer_name_ref 
                FROM reservations 
                LEFT JOIN tables ON reservations.table_id = tables.id 
                LEFT JOIN customers ON reservations.customer_id = customers.id 
                ORDER BY reservations.reservation_date DESC, reservations.reservation_time DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getReservationById($id){
        global $conn;
        $sql = "SELECT reservations.*, tables.table_number 
                FROM reservations 
                LEFT JOIN tables ON reservations.table_id = tables.id 
                WHERE reservations.id = $id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function getTodayReservations(){
        global $conn;
        $sql = "SELECT reservations.*, tables.table_number 
                FROM reservations 
                LEFT JOIN tables ON reservations.table_id = tables.id 
                WHERE reservations.reservation_date = CURDATE() 
                ORDER BY reservations.reservation_time ASC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getUpcomingReservations(){
        global $conn;
        $sql = "SELECT reservations.*, tables.table_number 
                FROM reservations 
                LEFT JOIN tables ON reservations.table_id = tables.id 
                WHERE reservations.reservation_date >= CURDATE() AND reservations.status IN ('pending', 'confirmed') 
                ORDER BY reservations.reservation_date ASC, reservations.reservation_time ASC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function addReservation($customer_id, $table_id, $customer_name, $customer_phone, $guest_count, $reservation_date, $reservation_time, $status, $notes){
        global $conn;
        $customer_id = $customer_id ? $customer_id : "NULL";
        $table_id = $table_id ? $table_id : "NULL";
        $sql = "INSERT INTO reservations (customer_id, table_id, customer_name, customer_phone, guest_count, reservation_date, reservation_time, status, notes) 
                VALUES ($customer_id, $table_id, '$customer_name', '$customer_phone', $guest_count, '$reservation_date', '$reservation_time', '$status', '$notes')";
        return mysqli_query($conn, $sql);
    }

    function updateReservation($id, $customer_id, $table_id, $customer_name, $customer_phone, $guest_count, $reservation_date, $reservation_time, $status, $notes){
        global $conn;
        $customer_id = $customer_id ? $customer_id : "NULL";
        $table_id = $table_id ? $table_id : "NULL";
        $sql = "UPDATE reservations SET customer_id=$customer_id, table_id=$table_id, customer_name='$customer_name', customer_phone='$customer_phone', guest_count=$guest_count, reservation_date='$reservation_date', reservation_time='$reservation_time', status='$status', notes='$notes' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function updateReservationStatus($id, $status){
        global $conn;
        $sql = "UPDATE reservations SET status='$status' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function deleteReservation($id){
        global $conn;
        $sql = "DELETE FROM reservations WHERE id = $id";
        return mysqli_query($conn, $sql);
    }

    function getTotalReservations(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM reservations WHERE reservation_date = CURDATE()";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    function getPendingReservations(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM reservations WHERE status = 'pending'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
?>
