<?php

class UserModel {
    private $users = [
        "shreya" => "1234",
        "rahul"  => "abcd"
    ];

    public function checkUser($username, $password) {
    // Step 1: Check karo ki username array me exist karta hai ya nahi
    if (isset($this->users[$username]) && $this->users[$username] === $password) {
        // Step 2: Agar username exist karta hai aur password match karta hai
        return true; // Login successful
    }

    // Step 3: Agar username exist nahi karta ya password galat hai
    return false; // Login fail
}
}