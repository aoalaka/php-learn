<?php
 // username, password, firstname, lastname, phone_number
require "../support/validate.support.php";
require_once "../support/helper.support.php";
/**
 * @throws Exception
 */
function register (array $requestObject = []): void {

    $username = $requestObject["username"];
    $password = $requestObject["password"];
    $confirm_password = $requestObject["confirm_password"];
    $firstName = $requestObject["firstname"];
    $lastName = $requestObject["lastname"];
    $phone_number = $requestObject["phone_number"];
//    $dob = $requestObject["dob"];


    if (isActiveSession($username)) {
        redirect("../views/dashboard.view.php");
    }
    
    if (confirmPasswordFails($password, $confirm_password)) {
        createSession('errors', ['register_failed' => ["Password and confirm password do not match!"]]);
        redirect("../views/index.php");
    }
    
    $validation  = validateInput($requestObject);
    
    if ($validation !== true) {
        createSession('errors', $validation);
        redirect("../views/index.php");
    }
    
    if ($user = createUser()) {  // createUser function is missing?
        createSession($username, true);
        createSession('user', $user);
        redirect("../views/dashboard.view.php");
    } else{
        deleteSession($username);
        createSession('errors', ['register_failed' => ["User registration failed!"]]);
        redirect("../views/index.php");
    }
    
    
}

function createUser(): true
{
    return true;
}

function confirmPasswordFails(mixed $password, mixed $confirm_password): bool
{
    return $password !== $confirm_password;
}

/**
 * @throws Exception
 */
function validateInput(array $requestObject = []): array | bool
{
    $rules = [
        'username' => 'min:3|max:50|must:alpha',
        'password' => 'min:8|max:50|must:alpha_numeric|must:upper_lower_sym',
        'firstname' => 'min:3|max:200|must:alpha|not:numeric',
        'lastname' => 'min:3|max:200|must:alpha|not:numeric',
        'phone_number' => 'min:11|max:15|must:numeric',
    ];
    
    $hasErrors = validateCustom(rules: $rules, inputObject:$requestObject);
    
    // Return true when there are no validation errors; otherwise, return the array of error messages.
    // $hasErrors is expected to be an array (possibly empty). count($hasErrors) === 0 means no errors were found.
    return count($hasErrors) === 0 ? true : $hasErrors;
    
}




// Handle direct POST submission to this script
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    register($_POST);
}
