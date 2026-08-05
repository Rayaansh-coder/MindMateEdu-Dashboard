<?php
// डेटाबेस कनेक्शन फाइल को जोड़ें
include 'db_connect.php';

$message = "";

// चेक करें कि क्या फॉर्म सबमिट हुआ है
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    // पासवर्ड को सुरक्षित (encrypt) करने के लिए
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $role = $_POST['role'];

    // डेटाबेस में डेटा डालने की SQL कमांड (यहाँ 'Name' कैपिटल 'N' के साथ है, जैसा आपके डेटाबेस में है)
    $sql = "INSERT INTO users (Name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";

    if ($conn->query($sql) === TRUE) {
        $message = "Registration successful! (रजिस्ट्रेशन सफल रहा!)";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindMateEdu - Register</title>
    <style>
        /* रयांश के लिए बेसिक और सुंदर डिज़ाइन (CSS) */
        body { 
            font-family: Arial, sans-serif; 
            background-color: #e0f7fa; /* हल्का नीला रंग */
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
        input, select { 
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
            color: green; 
            font-weight: bold; 
            background-color: #d4edda;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>MindMateEdu<br>Registration</h2>
    
    <!-- अगर रजिस्ट्रेशन सफल हो जाता है, तो यहाँ मैसेज दिखेगा -->
    <?php if($message != "") { echo "<p class='message'>$message</p>"; } ?>

    <form method="POST" action="">
        <label>Name (नाम):</label>
        <input type="text" name="name" placeholder="Enter your full name" required>

        <label>Email (ईमेल):</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Password (पासवर्ड):</label>
        <input type="password" name="password" placeholder="Create a password" required>

        <label>Role (आप कौन हैं?):</label>
        <select name="role">
            <option value="student">Student (छात्र)</option>
            <option value="counselor">Counselor (काउंसलर)</option>
        </select>

        <button type="submit">Register Now</button>
    </form>
</div>

</body>
</html>