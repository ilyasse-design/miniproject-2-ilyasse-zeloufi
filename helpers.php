<?php
function isLoggedIn(){
    return isset($_SESSION['user']);
}

function currentUser(){
    return $_SESSION['user'] ?? null;
}

function isAgent(){
    return isLoggedIn() && currentUser()['role'] === 'agent';
}

function isEtudiant(){
    return isLoggedIn() && currentUser()['role'] === 'etudiant';
}

function rootRedirect($page){
    $currentPath = $_SERVER['PHP_SELF'] ?? '';
    $prefix = '';

    if (strpos($currentPath, '/users/') !== false ||
        strpos($currentPath, '/students/') !== false ||
        strpos($currentPath, '/attestations/') !== false) {
        $prefix = '../';
    }

    header("Location: " . $prefix . $page);
    exit;
}

function requireLogin(){
    if (!isLoggedIn()) {
        rootRedirect("index.php");
    }
}

function requireAgent(){
    if (!isAgent()) {
        rootRedirect("access_denied.php");
    }
}

function requireEtudiant(){
    if (!isEtudiant()) {
        rootRedirect("access_denied.php");
    }
}
