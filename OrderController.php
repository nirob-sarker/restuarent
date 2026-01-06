<?php
    session_start();
    require_once('../model/OrderModel.php');
    require_once('../model/TableModel.php');
    require_once('../model/CustomerModel.php');

    if(!isset($_COOKIE['status'])){
        header('location: ../view/index.php');
        exit();
    }

    if(isset($_POST['create_order'])){
        $table_id = $_POST['table_id'] != "" ? $_POST['table_id'] : null;
        $customer_id = $_POST['customer_id'] != "" ? $_POST['customer_id'] : null;
        $user_id = $_SESSION['user_id'];
        $order_type = $_POST['order_type'];
        $notes = $_POST['notes'];
        $delivery_address = isset($_POST['delivery_address']) ? $_POST['delivery_address'] : "";

        $order_id = createOrder($table_id, $customer_id, $user_id, $order_type, $notes, $delivery_address);

        if($order_id){
            if($table_id){
                updateTableStatus($table_id, 'occupied');
            }
            header('location: ../view/orders.php?success=Order created successfully&order_id=' . $order_id);
            exit();
        } else {
            header('location: ../view/orders.php?error=Failed to create order');
            exit();
        }
    }

    if(isset($_POST['add_order_item'])){
        $order_id = $_POST['order_id'];
        $menu_item_id = $_POST['menu_item_id'];
        $item_name = $_POST['item_name'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $notes = $_POST['item_notes'];

        if(addOrderItem($order_id, $menu_item_id, $item_name, $price, $quantity, $notes)){
            $items = getOrderItems($order_id);
            $subtotal = 0;
            while($item = mysqli_fetch_assoc($items)){
                $subtotal += $item['subtotal'];
            }
            $tax = $subtotal * 0.05;
            $total = $subtotal + $tax;
            updateOrderTotals($order_id, $subtotal, $tax, 0, $total);

            header('location: ../view/orders.php?success=Item added to order&order_id=' . $order_id);
            exit();
        } else {
            header('location: ../view/orders.php?error=Failed to add item&order_id=' . $order_id);
            exit();
        }
    }

    if(isset($_GET['update_status'])){
        $id = $_GET['id'];
        $status = $_GET['update_status'];

        if(updateOrderStatus($id, $status)){
            $order = getOrderById($id);
            if($status == 'completed' || $status == 'cancelled'){
                if($order['table_id']){
                    updateTableStatus($order['table_id'], 'available');
                }
            }
            header('location: ../view/orders.php?success=Order status updated');
            exit();
        } else {
            header('location: ../view/orders.php?error=Failed to update status');
            exit();
        }
    }

    if(isset($_POST['update_payment'])){
        $id = $_POST['order_id'];
        $payment_method = $_POST['payment_method'];
        $payment_status = $_POST['payment_status'];

        if(updatePaymentStatus($id, $payment_method, $payment_status)){
            header('location: ../view/orders.php?success=Payment updated');
            exit();
        } else {
            header('location: ../view/orders.php?error=Failed to update payment');
            exit();
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        $order = getOrderById($id);
        if($order['table_id']){
            updateTableStatus($order['table_id'], 'available');
        }
        if(deleteOrder($id)){
            header('location: ../view/orders.php?success=Order deleted successfully');
            exit();
        } else {
            header('location: ../view/orders.php?error=Failed to delete order');
            exit();
        }
    }

    if(isset($_GET['delete_item'])){
        $item_id = $_GET['delete_item'];
        $order_id = $_GET['order_id'];
        if(deleteOrderItem($item_id)){
            $items = getOrderItems($order_id);
            $subtotal = 0;
            while($item = mysqli_fetch_assoc($items)){
                $subtotal += $item['subtotal'];
            }
            $tax = $subtotal * 0.05;
            $total = $subtotal + $tax;
            updateOrderTotals($order_id, $subtotal, $tax, 0, $total);

            header('location: ../view/orders.php?success=Item removed&order_id=' . $order_id);
            exit();
        } else {
            header('location: ../view/orders.php?error=Failed to remove item&order_id=' . $order_id);
            exit();
        }
    }
?>
