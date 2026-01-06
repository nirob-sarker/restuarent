<?php
    session_start();
    require_once('../model/MenuItemModel.php');

    if(!isset($_COOKIE['status'])){
        header('location: ../view/index.php');
        exit();
    }

    if(isset($_POST['add_menu_item'])){
        $category_id = $_POST['category_id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $status = $_POST['status'];
        $image = "";

        if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
            $image = time() . "_" . $_FILES['image']['name'];
            $target = "../asset/uploads/menu_items/" . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }

        if(addMenuItem($category_id, $name, $description, $price, $image, $status)){
            header('location: ../view/menu_items.php?success=Menu item added successfully');
            exit();
        } else {
            header('location: ../view/menu_items.php?error=Failed to add menu item');
            exit();
        }
    }

    if(isset($_POST['update_menu_item'])){
        $id = $_POST['id'];
        $category_id = $_POST['category_id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $status = $_POST['status'];
        $image = "";

        if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
            $image = time() . "_" . $_FILES['image']['name'];
            $target = "../asset/uploads/menu_items/" . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }

        if(updateMenuItem($id, $category_id, $name, $description, $price, $image, $status)){
            header('location: ../view/menu_items.php?success=Menu item updated successfully');
            exit();
        } else {
            header('location: ../view/menu_items.php?error=Failed to update menu item');
            exit();
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        if(deleteMenuItem($id)){
            header('location: ../view/menu_items.php?success=Menu item deleted successfully');
            exit();
        } else {
            header('location: ../view/menu_items.php?error=Failed to delete menu item');
            exit();
        }
    }
?>
