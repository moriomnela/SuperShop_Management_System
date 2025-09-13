<?php
   session_start();
   require_once 'connection.php';

   //Sign Up form
   if(isset($_POST['register'])){
       $name = $_POST['reg_name'];
       $email = $_POST['reg_email'];
       $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

       $checkEmail = $conn->query("SELECT email FROM customers Where email = '$email'");
           if($checkEmail->num_rows > 0){
            $_SESSION['register_error']='Email is already registered!';
            $_SESSION['active_form'] = 'register';
           } else{
              $conn->query("INSERT INTO customers (name,email,password)VALUES('$name','$email','$password')");
           }
            header("Location: login.php");
            exit();
   }

   //Login form
   if(isset($_POST['login-form'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM customers WHERE email = '$email'");

    if($result->num_rows > 0){
        $customers = $result->fetch_assoc();

        if(password_verify($password, $customers['password'])){
            $_SESSION['name'] = $customers['name'];
            $_SESSION['email'] = $customers['email'];

            if($customers['role'] === 'admin'){
                header("Location: admin_pannel.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: login.php");
    exit();
}
 
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>List of Users/Customer Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f8f9fa;
}
.header {
    background-color: #2d2a6e;
    color: white;
    padding: 1rem;
    border-radius: 0.5rem;
    margin: 2rem 0;
    text-align: center;
}
</style>
</head>
<body>

<div class="container mt-4">
    <div class="header">
        <h2> Users List 📋 </h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>name</th>    
                        <th>email</th>
                        <th>password</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM customers";
                    $query = $conn->query($sql);
                    $i = 1;
                    if ($query->num_rows > 0) {
                        while ($data = $query->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $i++ . "</td>";
                            echo "<td>" . htmlspecialchars($data['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($data['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($data['password']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='text-center'>No categories found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
