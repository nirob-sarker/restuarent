<?php
    require_once('database.php');

    function getAllStaff(){
        global $conn;
        $sql = "SELECT staff.*, users.username 
                FROM staff 
                LEFT JOIN users ON staff.user_id = users.id 
                ORDER BY staff.id DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getStaffById($id){
        global $conn;
        $sql = "SELECT * FROM staff WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function getActiveStaff(){
        global $conn;
        $sql = "SELECT * FROM staff WHERE status = 'active' ORDER BY name ASC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function addStaff($user_id, $name, $email, $phone, $position, $salary, $hire_date, $status, $address){
        global $conn;
        $user_id = $user_id ? $user_id : "NULL";
        $sql = "INSERT INTO staff (user_id, name, email, phone, position, salary, hire_date, status, address) 
                VALUES ($user_id, '$name', '$email', '$phone', '$position', $salary, '$hire_date', '$status', '$address')";
        return mysqli_query($conn, $sql);
    }

    function updateStaff($id, $user_id, $name, $email, $phone, $position, $salary, $hire_date, $status, $address){
        global $conn;
        $user_id = $user_id ? $user_id : "NULL";
        $sql = "UPDATE staff SET user_id=$user_id, name='$name', email='$email', phone='$phone', position='$position', salary=$salary, hire_date='$hire_date', status='$status', address='$address' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function deleteStaff($id){
        global $conn;
        $sql = "DELETE FROM staff WHERE id = $id";
        return mysqli_query($conn, $sql);
    }

    function getTotalStaff(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM staff WHERE status = 'active'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
?>
