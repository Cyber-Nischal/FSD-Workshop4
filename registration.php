<?php
$name = $email = $password = $confirm_password = "";
$name_err = $email_err = $password_err = $confirm_password_err = "";
$success_msg = "";

// FIXED PASSWORD REGEX
$pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";

    // Validation
    if (empty($name)) {
        $name_err = "Please enter name";
    }

    if (empty($email)) {
        $email_err = "Please enter email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format";
    }

    if (empty($password)) {
        $password_err = "Please enter password";
    } elseif (!preg_match($pattern, $password)) {
        $password_err = "Password must be at least 8 chars, include uppercase, lowercase, number & special char";
    }

    if (empty($confirm_password)) {
        $confirm_password_err = "Please confirm your password";
    } elseif ($password !== $confirm_password) {
        $confirm_password_err = "Passwords do not match";
    }

    if (empty($name_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)) {

        $users_file = "users.json";

        if (!file_exists($users_file)) {
            file_put_contents($users_file, json_encode([]));
        }

        $json_data = file_get_contents($users_file);
        $users_array = json_decode($json_data, true);

        if (!is_array($users_array)) {
            $users_array = [];
        }

        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        $new_user = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed_pass
        ];

        $users_array[] = $new_user;

        file_put_contents($users_file, json_encode($users_array, JSON_PRETTY_PRINT));

        $success_msg = "Form Validated Successfully!";

        // Reset form fields
        $name = $email = $password = $confirm_password = "";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<form method="post" id="form">
    <h1>User Registration</h1>

    <?php if($success_msg) echo "<p style='color:green;'>$success_msg</p>"; ?>

    <div>
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        <span style="color:red;"><?= $name_err ?></span>
    </div>

    <div>
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
        <span style="color:red;"><?= $email_err ?></span>
    </div>

    <div>
        <label>Password:</label>
        <input type="password" name="password">
        <span style="color:red;"><?= $password_err ?></span>
    </div>

    <div>
        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <span style="color:red;"><?= $confirm_password_err ?></span>
    </div>

    <button type="submit">Register</button>
</form>

</body>
</html>
