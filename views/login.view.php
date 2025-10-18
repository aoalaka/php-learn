<?php
session_start();
require_once('../support/session.support.php');
require_once('../support/validate.support.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
</head>
<body>

<?php
    $rules = [
            'phone_number'=>'min:8|max:15|must:numeric',
            'firstname'=>'min:3|max:50|must:alpha|not:numeric',
            'lastname'=>'min:3|max:50|must:alpha|not:numeric',
            'username'=>'min:3|max:50|must:alpha',
            'password'=>'min:3|max:50|must:alpha_numeric',
    ];

    $requestObject = [
            'username' => 'aalaka01',
            'firstname' => 'abdulquadri',
            'lastname' => 'alaka',
            'phone_number' => '08121673986',
            'password' => 'pwd1',
            'confirm_password' => 'pwd2',
    ];

    try {
        $validator = validateCustom(rules: $rules, inputObject: $requestObject);
        print_r($validator);
    } catch (Exception $e) {
        print($e->getMessage());
    }
?>
</body>
</html>