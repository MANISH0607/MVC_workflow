<?php
// Step 1: LoginController class ko include karo
require_once "controller/LoginController.php";

// Step 2: LoginController ka object create karo
$controller = new LoginController();

// Step 3: Login process ko start karo
// handleRequest() function internally:
//   - Form submit hua ya nahi check karta hai
//   - Agar submit hua → username/password validate karta hai
//   - Agar correct → dashboard page dikhata hai
//   - Agar incorrect → error page dikhata hai
$controller->handleRequest();
