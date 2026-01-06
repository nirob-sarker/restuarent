<?php
    require_once('database.php');

    function getAllMenuItems(){
        global $conn;
        $sql = "SELECT menu_items.*, categories.name as category_name 
                FROM menu_items 
                LEFT JOIN categories ON menu_items.category_id = categories.id 
                ORDER BY menu_items.id DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getMenuItemById($id){
        global $conn;
        $sql = "SELECT * FROM menu_items WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function getMenuItemsByCategory($category_id){
        global $conn;
        $sql = "SELECT * FROM menu_items WHERE category_id = $category_id AND status = 'available'";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getAvailableMenuItems(){
        global $conn;
        $sql = "SELECT menu_items.*, categories.name as category_name 
                FROM menu_items 
                LEFT JOIN categories ON menu_items.category_id = categories.id 
                WHERE menu_items.status = 'available' 
                ORDER BY categories.name, menu_items.name";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function addMenuItem($category_id, $name, $description, $price, $image, $status){
        global $conn;
        $sql = "INSERT INTO menu_items (category_id, name, description, price, image, status) 
                VALUES ($category_id, '$name', '$description', $price, '$image', '$status')";
        return mysqli_query($conn, $sql);
    }

    function updateMenuItem($id, $category_id, $name, $description, $price, $image, $status){
        global $conn;
        if($image != ""){
            $sql = "UPDATE menu_items SET category_id=$category_id, name='$name', description='$description', price=$price, image='$image', status='$status' WHERE id=$id";
        } else {
            $sql = "UPDATE menu_items SET category_id=$category_id, name='$name', description='$description', price=$price, status='$status' WHERE id=$id";
        }
        return mysqli_query($conn, $sql);
    }

    function deleteMenuItem($id){
        global $conn;
        $sql = "DELETE FROM menu_items WHERE id = $id";
        return mysqli_query($conn, $sql);
    }

    function getTotalMenuItems(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM menu_items";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
?>
