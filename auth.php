<?php
require 'session.php';

function require_login(){
    if (!session_get('user')) {
        header('Location: /Book_Management_System/pages/login.php');
        exit();
    }
}

function current_user(){
    return session_get('user');
}

function logout(){
    session_delete('user');
    session_regenerate();
    session_destroy();
    header('Location: /Book_Management_System/pages/login.php?msg=Logged out successfully');
    exit();
}
?>