<?php
// सेशन शुरू करें (लॉगिन को याद रखने के लिए)
session_start();

// डेटाबेस कनेक्शन फाइल को जोड़ें
include 'db_connect.php';

$message = "";

// चेक करें कि क्या फॉर्म सबमिट हुआ है
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // डेटाबेस में ईमेल ढूँढने की SQL कमांड
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    // अगर ईमेल मिल जाता है
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // पासवर्ड चेक करें (password_verify का इस्तेमाल करके)
        if (password_verify($password, $row['password'])) {
            // लॉगिन सफल होने पर यूज़र की जानकारी सेशन में सेव करें
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name']; // 
            $_SESSION['role'] = $row['role'];
            
           // $message = "Login Successful! Welcome, " . $row['Name'] . "!";
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Error: Incorrect Password! (पासवर्ड गलत है)";
        }
    } else {
        $message = "Error: No account found with this email! (इस ईमेल से कोई अकाउंट नहीं मिला)";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindMateEdu - Login</title>
    <style>
        /* डिज़ाइन (CSS) */
        body { 
            font-family: Arial, sans-serif; 
            background-color: #e0f7fa; 
            padding: 50px; 
        }
        .container { 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            max-width: 400px; 
            margin: auto; 
        }
        h2 { text-align: center; color: #00796b; }
        input { 
            width: 100%; 
            padding: 10px; 
            margin: 10px 0 20px 0; 
            border: 1px solid #ccc; 
            border-radius: 5px; 
            box-sizing: border-box; 
        }
        button { 
            width: 100%; 
            padding: 12px; 
            background-color: #00796b; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px;
        }
        button:hover { background-color: #004d40; }
        .message { 
            text-align: center; 
            font-weight: bold; 
            padding: 10px;
            border-radius: 5px;
        }
        .success { color: green; background-color: #d4edda; }
        .error { color: red; background-color: #f8d7da; }
    </style>
</head>
<body>

<div class="container">
    <h2>MindMateEdu<br>Login</h2>
    
    <!-- लॉगिन का मैसेज दिखाने के लिए -->
    <?php 
    if($message != "") { 
        // अगर मैसेज में 'Successful' है तो हरा रंग, नहीं तो लाल रंग
        $class = (strpos($message, 'Successful') !== false) ? 'success' : 'error';
        echo "<p class='message $class'>$message</p>"; 
    } 
    ?>

    <form method="POST" action="">
        <label>Email (ईमेल):</label>
        <input type="email" name="email" placeholder="Enter your registered email" required>

        <label>Password (पासवर्ड):</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <button type="submit">Login Now</button>
    </form>
</div>

</body>
</html>