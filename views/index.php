<?php
require_once('../support/session.support.php');
require_once '../functions/register.function.php';

/*$rules = [
    'phone_number'=>'min:11|max:15|must:numeric',
    'firstname'=>'min:3|max:4|must:alpha|not:numeric',
    'lastname'=>'min:3|max:4|must:alpha|not:numeric',
    'username'=>'min:3|max:50|must:alpha',
];

$requestObject = [
    'username' => 'Se',
    'firstname' => '6666',
    'lastname' => 'Doe43',
    'phone_number' => 'aaaa',
];

try {
    $validator = validateCustom(rules: $rules, inputObject: $requestObject);
    print_r($validator);
} catch (Exception $e) {
    print($e->getMessage());
}*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zuri Project</title>
  <meta name="description" content="Zuri Project">
  <meta name="theme-color" content="#ffffff">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- Place favicon.ico in the project root if desired -->
  <style>
    /* Minimal reset and basic styles */
    html, body { margin: 0; padding: 0; }
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif; line-height: 1.5; }
    header, main, footer { padding: 1rem; max-width: 960px; margin: 0 auto; }
    header { border-bottom: 1px solid #eee; }
    footer { border-top: 1px solid #eee; color: #666; font-size: 0.9rem; }
    form { display: grid; grid-template-columns: 1fr; /* One column, inputs will stack */
        gap: 10px; }
    input, textarea { height: 24px; width: 30%; margin: 0 auto; border-radius: 4px; }
    h1 {align-content: center; text-align: center; }
    button {width: 10%; margin: 0 auto; border-radius: 4px; height: 24px}
  </style>
</head>
<body>
  <header>
    <nav aria-label="Primary">
      <!-- Add nav links here -->
    </nav>
  </header>
  <main>
      <h1>Sign up </h1>
    <form action="../functions/register.function.php" method="post">
        <input type="text" name="firstname" placeholder="First name" required>
        <input type="text" name="lastname" placeholder="Last name" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>
        <input type="text" name="phone_number" placeholder="Phone number" required>
        <button name="submit">Sign up</button>
    </form>
      <p>
          <?php
              if ($errors = getSession('errors')) {
                  // print_r($errors);
                  foreach ($errors as $column => $error) {
                      foreach ($error as $message) {
                          echo $column . ': ' . $message . "<br>";
                      }
                  }
                  // Clear errors after displaying so they don't persist on refresh
                  deleteSession('errors');
              }
          ?>
      </p>
  </main>
  <footer>
    <p>&copy; <?php echo date('Y'); ?> Zuri Project</p>
  </footer>
</body>
</html>
    
