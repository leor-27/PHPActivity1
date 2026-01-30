<?php
session_start();
include 'db.php';

$step = $_POST['step'] ?? 'login';

if ($step === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        echo "<script>
            alert('Missing credentials.'); 
            window.history.back();
        </script>";
        exit;
    }

    // checks the admin
    $adminRow = $conn->prepare("SELECT * FROM Admin WHERE EMAIL = ? LIMIT 1");
    $adminRow->bind_param("s", $email);
    $adminRow->execute();
    $adminResult = $adminRow->get_result();

    if ($admin = $adminResult->fetch_assoc()) {
        if ($password === 'Admin123') {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['role'] = 'Admin';
            header("Location: ../admin-list.php");
            exit;
        }
    }

    // checks users
    $userRow = $conn->prepare("SELECT USER_ID, PASSWORD FROM User WHERE EMAIL = ? LIMIT 1");
    $userRow->bind_param("s", $email);
    $userRow->execute();
    $result = $userRow->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['PASSWORD'])) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $user['USER_ID'];
            $_SESSION['role'] = 'User';
            header("Location: ../user-profile.php");
            exit;
        }
    }

    echo "<script>
        alert('Invalid email or password.'); 
        window.history.back();
    </script>";
    exit;
}

if ($step === 'signup') {
    $first = trim($_POST['firstName'] ?? '');
    $middle = trim($_POST['middleName'] ?? '');
    $last = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $birthdate = $_POST['birthdate'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? '';

    if (!$first || !$last || !$email || !$birthdate || !$phone || !$gender) {
        echo "<script>
            alert('All fields are required.');
            window.history.back();
        </script>";
        exit;
    }

    $gender = strtolower($gender) === 'male' ? 'M' : 'F';
    $fullName = trim("$first $middle $last");

    $plainPassword = bin2hex(random_bytes(4));
    $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);

    $check = $conn->prepare("
        SELECT USER_ID 
        FROM User 
        WHERE EMAIL = ? OR MOBILE_NUMBER = ?
    ");
    $check->bind_param("ss", $email, $phone);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>
            alert('Email or mobile number already registered.');
            window.history.back();
        </script>";
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO User 
        (EMAIL, PASSWORD, NAME, BIRTHDATE, MOBILE_NUMBER, GENDER)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssssss",
        $email,
        $passwordHash,
        $fullName,
        $birthdate,
        $phone,
        $gender
    );
    $stmt->execute();

    echo "<script>
        alert('Account created! Your password is: {$plainPassword}');
        window.location.href = '../index.php?newuser=' + encodeURIComponent('{$first}');
    </script>";
    exit;

}
