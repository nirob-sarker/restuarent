<?php
    session_start();
    require_once('../model/StaffModel.php');

    if(!isset($_COOKIE['status'])){
        header('location: ../view/index.php');
        exit();
    }

    if(isset($_POST['add_staff'])){
        $user_id = $_POST['user_id'] != "" ? $_POST['user_id'] : null;
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $position = $_POST['position'];
        $salary = $_POST['salary'];
        $hire_date = $_POST['hire_date'];
        $status = $_POST['status'];
        $address = $_POST['address'];

        if(addStaff($user_id, $name, $email, $phone, $position, $salary, $hire_date, $status, $address)){
            header('location: ../view/staff.php?success=Staff added successfully');
            exit();
        } else {
            header('location: ../view/staff.php?error=Failed to add staff');
            exit();
        }
    }

    if(isset($_POST['update_staff'])){
        $id = $_POST['id'];
        $user_id = $_POST['user_id'] != "" ? $_POST['user_id'] : null;
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $position = $_POST['position'];
        $salary = $_POST['salary'];
        $hire_date = $_POST['hire_date'];
        $status = $_POST['status'];
        $address = $_POST['address'];

        if(updateStaff($id, $user_id, $name, $email, $phone, $position, $salary, $hire_date, $status, $address)){
            header('location: ../view/staff.php?success=Staff updated successfully');
            exit();
        } else {
            header('location: ../view/staff.php?error=Failed to update staff');
            exit();
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        if(deleteStaff($id)){
            header('location: ../view/staff.php?success=Staff deleted successfully');
            exit();
        } else {
            header('location: ../view/staff.php?error=Failed to delete staff');
            exit();
        }
    }
?>
