<?php
session_start();

$ERROR = "";

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // statický admin účet
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['loggedin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $ERROR = "Nesprávné přihlašovací údaje.";
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8" />
    <title>Přihlášení - CMS</title>
</head>
<body>
    <h2>Přihlášení do CMS</h2>

    <?php if ($ERROR) echo "<p style='color:red'>$ERROR</p>"; ?>

    <form method="post">
        <label>Uživatelské jméno:<br>
            <input type="text" name="username" required>
        </label><br><br>

        <label>Heslo:<br>
            <input type="password" name="password" required>
        </label><br><br>

        <button type="submit">Přihlásit</button>
    </form>
</body>
</html>
