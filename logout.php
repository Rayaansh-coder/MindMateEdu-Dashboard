<?php
session_start();
session_unset();    // सारे सेशन वेरिएबल्स हटा दें
session_destroy();  // सेशन को पूरी तरह से खत्म कर दें

// लॉगआउट होने के बाद यूज़र को वापस लॉगिन पेज पर भेज दें
header("Location: login.php");
exit();
?>