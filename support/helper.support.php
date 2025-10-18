<?php require_once 'session.support.php';

function redirect($page): void
{
    header("Location: $page");
}

function isActiveSession($username):bool{
    return !empty( getSession($username));
}

function dd($arg): void
{
    echo "<pre>";

    print_r($arg);
    die();

    echo "</pre>";

}

function checkPasswordStrengthCtype($password): bool
{
    $hasUppercase = false;
    $hasLowercase = false;
    $hasSymbol = false;

    for ($i = 0; $i < strlen($password); $i++) {
        $char = $password[$i];
        if (ctype_upper($char)) {
            $hasUppercase = true;
        } elseif (ctype_lower($char)) {
            $hasLowercase = true;
        } elseif (!ctype_alnum($char)) { // If it's not alphanumeric, it's a symbol
            $hasSymbol = true;
        }
    }

    if ($hasUppercase && $hasLowercase && $hasSymbol) {
        return true;
    } else {
        return false;
    }
}