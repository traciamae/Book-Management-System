<?php
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => false,
    'cookie_samesite' => 'Lax'
]);

function session_set($key, $value){
    $_SESSION[$key] = $value;
}

function session_get($key){
    return $_SESSION[$key] ?? null;
}

function session_delete($key){
    unset($_SESSION[$key]);
}

function session_regenerate(){
    session_regenerate_id(true);
}
?>