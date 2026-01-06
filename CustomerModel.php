<?php
    require_once('database.php');

    function getAllCustomers(){
        global $conn;
        $sql = "SELECT * FROM customers ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getCustomerById($id){
        global $conn;
        $sql = "SELECT * FROM customers WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function getCustomerByPhone($phone){
        global $conn;
        $sql = "SELECT * FROM customers WHERE phone = '$phone'";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function addCustomer($name, $phone, $email, $address){
        global $conn;
        $sql = "INSERT INTO customers (name, phone, email, address) 
                VALUES ('$name', '$phone', '$email', '$address')";
        if(mysqli_query($conn, $sql)){
            return mysqli_insert_id($conn);
        }
        return false;
    }

    function updateCustomer($id, $name, $phone, $email, $address){
        global $conn;
        $sql = "UPDATE customers SET name='$name', phone='$phone', email='$email', address='$address' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function updateCustomerOrders($id, $order_total){
        global $conn;
        $sql = "UPDATE customers SET total_orders = total_orders + 1, total_spent = total_spent + $order_total WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function deleteCustomer($id){
        global $conn;
        $sql = "DELETE FROM customers WHERE id = $id";
        return mysqli_query($conn, $sql);
    }

    function getTotalCustomers(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM customers";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    function searchCustomers($search){
        global $conn;
        $sql = "SELECT * FROM customers WHERE name LIKE '%$search%' OR phone LIKE '%$search%' OR email LIKE '%$search%'";
        $result = mysqli_query($conn, $sql);
        return $result;
    }
?>
