<?php
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $users = json_decode(file_get_contents('users.json'), true);

    $exists = false;

    foreach ($users as $user) {
        if ($user['username'] == $username) {
            $exists = true;
        }
    }

    // Only register if username doesn't exist
    if (!$exists) {
        $newUser = [
            "username" => $username,
            "password" => $password,
            "loggedtimes" => 0
        ];

        $users[] = $newUser;

        file_put_contents('users.json', json_encode($users));
    }
?>

<!-- Send information to success page either way -->
<form id="successForm" action="./success.php" method="post">
    <input type="hidden" name="username" value="<?= htmlspecialchars($username) ?>">
    <input type="hidden" name="password" value="<?= htmlspecialchars($password) ?>">
    <input type="hidden" name="exists" value="<?= $exists ?>">
</form>

<script>
    document.getElementById("successForm").submit();
</script>