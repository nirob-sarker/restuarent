<?php
    require_once('database.php');

    function getAllOrders(){
        global $conn;
        $sql = "SELECT orders.*, tables.table_number, customers.name as customer_name, users.full_name as staff_name 
                FROM orders 
                LEFT JOIN tables ON orders.table_id = tables.id 
                LEFT JOIN customers ON orders.customer_id = customers.id 
                LEFT JOIN users ON orders.user_id = users.id 
                ORDER BY orders.id DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getOrderById($id){
        global $conn;
        $sql = "SELECT orders.*, tables.table_number, customers.name as customer_name 
                FROM orders 
                LEFT JOIN tables ON orders.table_id = tables.id 
                LEFT JOIN customers ON orders.customer_id = customers.id 
                WHERE orders.id = $id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function getOrdersByStatus($status){
        global $conn;
        $sql = "SELECT orders.*, tables.table_number, customers.name as customer_name 
                FROM orders 
                LEFT JOIN tables ON orders.table_id = tables.id 
                LEFT JOIN customers ON orders.customer_id = customers.id 
                WHERE orders.status = '$status' 
                ORDER BY orders.id DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getActiveOrders(){
        global $conn;
        $sql = "SELECT orders.*, tables.table_number, customers.name as customer_name 
                FROM orders 
                LEFT JOIN tables ON orders.table_id = tables.id 
                LEFT JOIN customers ON orders.customer_id = customers.id 
                WHERE orders.status IN ('active', 'in-kitchen', 'ready') 
                ORDER BY orders.id DESC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function getKitchenOrders(){
        global $conn;
        $sql = "SELECT orders.*, tables.table_number 
                FROM orders 
                LEFT JOIN tables ON orders.table_id = tables.id 
                WHERE orders.status IN ('active', 'in-kitchen') 
                ORDER BY orders.created_at ASC";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function createOrder($table_id, $customer_id, $user_id, $order_type, $notes, $delivery_address){
        global $conn;
        $table_id = $table_id ? $table_id : "NULL";
        $customer_id = $customer_id ? $customer_id : "NULL";
        $sql = "INSERT INTO orders (table_id, customer_id, user_id, order_type, notes, delivery_address) 
                VALUES ($table_id, $customer_id, $user_id, '$order_type', '$notes', '$delivery_address')";
        if(mysqli_query($conn, $sql)){
            return mysqli_insert_id($conn);
        }
        return false;
    }

    function updateOrderTotals($order_id, $subtotal, $tax, $discount, $total){
        global $conn;
        $sql = "UPDATE orders SET subtotal=$subtotal, tax=$tax, discount=$discount, total=$total WHERE id=$order_id";
        return mysqli_query($conn, $sql);
    }

    function updateOrderStatus($id, $status){
        global $conn;
        $completed = "";
        if($status == 'completed'){
            $completed = ", completed_at = NOW()";
        }
        $sql = "UPDATE orders SET status='$status' $completed WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function updatePaymentStatus($id, $payment_method, $payment_status){
        global $conn;
        $sql = "UPDATE orders SET payment_method='$payment_method', payment_status='$payment_status' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function deleteOrder($id){
        global $conn;
        $sql = "DELETE FROM orders WHERE id = $id";
        return mysqli_query($conn, $sql);
    }

    function getTotalOrders(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM orders";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    function getTodayOrders(){
        global $conn;
        $sql = "SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    function getTodayRevenue(){
        global $conn;
        $sql = "SELECT SUM(total) as revenue FROM orders WHERE DATE(created_at) = CURDATE() AND payment_status = 'paid'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['revenue'] ? $row['revenue'] : 0;
    }

    function getOrderItems($order_id){
        global $conn;
        $sql = "SELECT order_items.*, menu_items.name as item_name, menu_items.image 
                FROM order_items 
                LEFT JOIN menu_items ON order_items.menu_item_id = menu_items.id 
                WHERE order_items.order_id = $order_id";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function addOrderItem($order_id, $menu_item_id, $item_name, $price, $quantity, $notes){
        global $conn;
        $subtotal = $price * $quantity;
        $sql = "INSERT INTO order_items (order_id, menu_item_id, item_name, price, quantity, subtotal, notes) 
                VALUES ($order_id, $menu_item_id, '$item_name', $price, $quantity, $subtotal, '$notes')";
        return mysqli_query($conn, $sql);
    }

    function updateOrderItemStatus($id, $status){
        global $conn;
        $sql = "UPDATE order_items SET status='$status' WHERE id=$id";
        return mysqli_query($conn, $sql);
    }

    function deleteOrderItem($id){
        global $conn;
        $sql = "DELETE FROM order_items WHERE id = $id";
        return mysqli_query($conn, $sql);
    }
?>
