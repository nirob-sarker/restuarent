<?php
    session_start();
    require_once('../model/database.php');

    if(isset($_POST['login'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $remember = isset($_POST['remember']) ? true : false;

        $sql = "SELECT * FROM users WHERE username = '$username' AND status = 'active'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){
            $user = mysqli_fetch_assoc($result);
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];

                if($remember){
                    setcookie('status', 'loggedin', time() + (86400 * 30), "/");
                    setcookie('username', $username, time() + (86400 * 30), "/");
                } else {
                    setcookie('status', 'loggedin', time() + 3600, "/");
                }

                header('location: ../view/dashboard.php');
                exit();
            } else {
                header('location: ../view/index.php?error=Invalid password');
                exit();
            }
        } else {
            header('location: ../view/index.php?error=User not found or inactive');
            exit();
        }
    }

    if(isset($_POST['signup'])){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $full_name = $_POST['full_name'];
        $phone = $_POST['phone'];
        $role = $_POST['role'];

        $check_sql = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = mysqli_query($conn, $check_sql);

        if(mysqli_num_rows($check_result) > 0){
            header('location: ../view/signup.php?error=Username or Email already exists');
            exit();
        }

        $sql = "INSERT INTO users (username, email, password, full_name, phone, role, status) 
                VALUES ('$username', '$email', '$password', '$full_name', '$phone', '$role', 'active')";

        if(mysqli_query($conn, $sql)){
            header('location: ../view/index.php?success=Account created successfully. Please login.');
            exit();
        } else {
            header('location: ../view/signup.php?error=Registration failed. Try again.');
            exit();
        }
    }
?>
