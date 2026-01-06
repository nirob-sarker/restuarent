<?php
    session_start();
    require_once('../model/ReservationModel.php');
    require_once('../model/TableModel.php');

    if(!isset($_COOKIE['status'])){
        header('location: ../view/index.php');
        exit();
    }

    if(isset($_POST['add_reservation'])){
        $customer_id = $_POST['customer_id'] != "" ? $_POST['customer_id'] : null;
        $table_id = $_POST['table_id'] != "" ? $_POST['table_id'] : null;
        $customer_name = $_POST['customer_name'];
        $customer_phone = $_POST['customer_phone'];
        $guest_count = $_POST['guest_count'];
        $reservation_date = $_POST['reservation_date'];
        $reservation_time = $_POST['reservation_time'];
        $status = $_POST['status'];
        $notes = $_POST['notes'];

        if(addReservation($customer_id, $table_id, $customer_name, $customer_phone, $guest_count, $reservation_date, $reservation_time, $status, $notes)){
            if($table_id && $status == 'confirmed'){
                updateTableStatus($table_id, 'reserved');
            }
            header('location: ../view/reservations.php?success=Reservation added successfully');
            exit();
        } else {
            header('location: ../view/reservations.php?error=Failed to add reservation');
            exit();
        }
    }

    if(isset($_POST['update_reservation'])){
        $id = $_POST['id'];
        $customer_id = $_POST['customer_id'] != "" ? $_POST['customer_id'] : null;
        $table_id = $_POST['table_id'] != "" ? $_POST['table_id'] : null;
        $customer_name = $_POST['customer_name'];
        $customer_phone = $_POST['customer_phone'];
        $guest_count = $_POST['guest_count'];
        $reservation_date = $_POST['reservation_date'];
        $reservation_time = $_POST['reservation_time'];
        $status = $_POST['status'];
        $notes = $_POST['notes'];

        if(updateReservation($id, $customer_id, $table_id, $customer_name, $customer_phone, $guest_count, $reservation_date, $reservation_time, $status, $notes)){
            header('location: ../view/reservations.php?success=Reservation updated successfully');
            exit();
        } else {
            header('location: ../view/reservations.php?error=Failed to update reservation');
            exit();
        }
    }

    if(isset($_GET['update_status'])){
        $id = $_GET['id'];
        $status = $_GET['update_status'];

        $reservation = getReservationById($id);
        if(updateReservationStatus($id, $status)){
            if($reservation['table_id']){
                if($status == 'confirmed'){
                    updateTableStatus($reservation['table_id'], 'reserved');
                } else if($status == 'cancelled' || $status == 'completed'){
                    updateTableStatus($reservation['table_id'], 'available');
                }
            }
            header('location: ../view/reservations.php?success=Reservation status updated');
            exit();
        } else {
            header('location: ../view/reservations.php?error=Failed to update status');
            exit();
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        $reservation = getReservationById($id);
        if($reservation['table_id']){
            updateTableStatus($reservation['table_id'], 'available');
        }
        if(deleteReservation($id)){
            header('location: ../view/reservations.php?success=Reservation deleted successfully');
            exit();
        } else {
            header('location: ../view/reservations.php?error=Failed to delete reservation');
            exit();
        }
    }
?>

