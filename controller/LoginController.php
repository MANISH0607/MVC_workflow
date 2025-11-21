<?php
require_once "model/UserModel.php";  //Iska matlab hai UserModel.php file ko include karna, jo database se user data check karega.

//Ye ek controller class hai, jiska kaam hai user ka request handle karna aur proper view (page) load karna.
class LoginController
{


    //Ye method check karega ki login form submit hua hai ya nahi.  Agar form submit nahi hua, to login page show karega.
    public function handleRequest()
    {

        // Step 1: Check karo ki form submit hua hai ya nahi
        if (!isset($_POST['username']) || !isset($_POST['password'])) {
            // Agar username ya password set nahi hai, to login page dikhao
            require "view/login.php";
            return; // Function yahi stop ho jata hai
        }

        // Step 2: Form se data fetch karo
        $username = $_POST['username']; // User ka username
        $password = $_POST['password']; // User ka password

        // Step 3: Model ka object banao
        $model = new UserModel();

        // Step 4: Database me check karo ki user exist karta hai ya nahi
        $result = $model->checkUser($username, $password);

        // Step 5: Result ke basis par view load karo
        if ($result) {
            // Agar user exist karta hai, dashboard dikhaye
            require "view/dashboard.php";
        } else {
            // Agar user exist nahi karta, error page dikhao
            require "view/error.php";
        }
    }

}
