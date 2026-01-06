<?php
    session_start();
    require_once('../model/TableModel.php');

    if(!isset($_COOKIE['status'])){
        header('location: ../view/index.php');
        exit();
    }

    if(isset($_POST['add_table'])){
        $table_number = $_POST['table_number'];
        $capacity = $_POST['capacity'];
        $status = $_POST['status'];
        $location = $_POST['location'];

        if(addTable($table_number, $capacity, $status, $location)){
            header('location: ../view/tables.php?success=Table added successfully');
            exit();
        } else {
            header('location: ../view/tables.php?error=Failed to add table');
            exit();
        }
    }

    if(isset($_POST['update_table'])){
        $id = $_POST['id'];
        $table_number = $_POST['table_number'];
        $capacity = $_POST['capacity'];
        $status = $_POST['status'];
        $location = $_POST['location'];

        if(updateTable($id, $table_number, $capacity, $status, $location)){
            header('location: ../view/tables.php?success=Table updated successfully');
            exit();
        } else {
            header('location: ../view/tables.php?error=Failed to update table');
            exit();
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        if(deleteTable($id)){
            header('location: ../view/tables.php?success=Table deleted successfully');
            exit();
        } else {
            header('location: ../view/tables.php?error=Failed to delete table');
            exit();
        }
    }

    if(isset($_GET['update_status'])){
        $id = $_GET['id'];
        $status = $_GET['update_status'];
        if(updateTableStatus($id, $status)){
            header('location: ../view/tables.php?success=Table status updated');
            exit();
        } else {
            header('location: ../view/tables.php?error=Failed to update status');
            exit();
        }
    }
?>
