<?php
    require_once('database.php');

    function getAllCategories(){
        global $conn;
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getCategoryById($id){
        global $conn;
        $sql = "SELECT * FROM categories WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function getActiveCategories(){
        global $conn;
        $sql = "SELECT * FROM categories WHERE status = 'active' ORDER BY name ASC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function addCategory($name, $description, $image, $status){
        global $conn;
        $sql = "INSERT INTO categories (name, description, image, status) VALUES ('$name', '$description', '$image', '$status')";
        return mysqli_query($conn, $sql);
    }

    function updateCategory($id, $name, $description, $image, $status){
        global $conn;
        if($image != ""){
            $sql = "UPDATE categories SET name='$name', description='$description', image='$image', status='$status' WHERE id=$id";
        } else {
            $sql = "UPDATE categories SET name='$name', description='$description', status='$status' WHERE id=$id";
        }
        return mysqli_query($conn, $sql);
    }

    function deleteCategory($id){
        global $conn;
        $sql = "DELETE FROM categories WHERE id = $id";
        return mysqli_query($conn, $sql);
    }

    function getTotalCategories(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM categories";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
?>
