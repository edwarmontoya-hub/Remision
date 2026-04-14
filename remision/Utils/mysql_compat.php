<?php
if (!function_exists('mysql_error')) {
    function mysql_error() {
        return mysqli_error(Database::getInstance());
    }
}

if (!function_exists('mysql_connect')) {
    function mysql_connect($host, $user, $pass) {
        return mysqli_connect($host, $user, $pass);
    }
}

if (!function_exists('mysql_select_db')) {
    function mysql_select_db($db, $conn = null) {
        return mysqli_select_db($conn ?: Database::getInstance(), $db);
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($sql, $conn = null) {
        return mysqli_query($conn ?: Database::getInstance(), $sql);
    }
}

if (!function_exists('mysql_fetch_assoc')) {
    function mysql_fetch_assoc($result) {
        return mysqli_fetch_assoc($result);
    }
}

if (!function_exists('mysql_fetch_array')) {
    function mysql_fetch_array($result) {
        return mysqli_fetch_array($result);
    }
}

if (!function_exists('mysql_fetch_row')) {
    function mysql_fetch_row($result) {
        return mysqli_fetch_row($result);
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result) {
        return mysqli_num_rows($result);
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($str) {
        return mysqli_real_escape_string(Database::getInstance(), $str);
    }
}

if (!function_exists('mysql_free_result')) {
    function mysql_free_result($result) {
        return mysqli_free_result($result);
    }
}

if (!function_exists('mysql_insert_id')) {
    function mysql_insert_id() {
        return mysqli_insert_id(Database::getInstance());
    }
}
