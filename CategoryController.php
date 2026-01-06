<?php
    session_start();
    require_once('../model/CategoryModel.php');

    if(!isset($_COOKIE['status'])){
        header('location: ../view/index.php');
        exit();
    }

    if(isset($_POST['add_category'])){
        $name = $_POST['name'];
        $description = $_POST['description'];
        $status = $_POST['status'];
        $image = "";

        if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
            $image = time() . "_" . $_FILES['image']['name'];
            $target = "../asset/uploads/categories/" . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }

        if(addCategory($name, $description, $image, $status)){
            header('location: ../view/categories.php?success=Category added successfully');
            exit();
        } else {
            header('location: ../view/categories.php?error=Failed to add category');
            exit();
        }
    }

    if(isset($_POST['update_category'])){
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $status = $_POST['status'];
        $image = "";

        if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
            $image = time() . "_" . $_FILES['image']['name'];
            $target = "../asset/uploads/categories/" . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }

        if(updateCategory($id, $name, $description, $image, $status)){
            header('location: ../view/categories.php?success=Category updated successfully');
            exit();
        } else {
            header('location: ../view/categories.php?error=Failed to update category');
            exit();
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        if(deleteCategory($id)){
            header('location: ../view/categories.php?success=Category deleted successfully');
            exit();
        } else {
            header('location: ../view/categories.php?error=Failed to delete category');
            exit();
        }
    }
?>
