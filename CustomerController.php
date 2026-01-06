<?php
    session_start();
    require_once('../model/CustomerModel.php');

    if(!isset($_COOKIE['status'])){
        header('location: ../view/index.php');
        exit();
    }

    if(isset($_POST['add_customer'])){
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];

        if(addCustomer($name, $phone, $email, $address)){
            header('location: ../view/customers.php?success=Customer added successfully');
            exit();
        } else {
            header('location: ../view/customers.php?error=Failed to add customer');
            exit();
        }
    }

    if(isset($_POST['update_customer'])){
        $id = $_POST['id'];
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];

        if(updateCustomer($id, $name, $phone, $email, $address)){
            header('location: ../view/customers.php?success=Customer updated successfully');
            exit();
        } else {
            header('location: ../view/customers.php?error=Failed to update customer');
            exit();
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        if(deleteCustomer($id)){
            header('location: ../view/customers.php?success=Customer deleted successfully');
            exit();
        } else {
            header('location: ../view/customers.php?error=Failed to delete customer');
            exit();
        }
    }
?>
