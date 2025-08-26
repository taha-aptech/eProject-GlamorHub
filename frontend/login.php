<?php
include "nav.php"; 
include "db.php";


$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT client_id, name, password, role_id FROM clients WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $name, $hashed, $role_id);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $hashed)) {
            $_SESSION['client_id'] = $id;
            $_SESSION['client_name'] = $name;
            $_SESSION['role_id'] = $role_id;
            echo "<script>window.location='index.php';</script>";
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>


<?php // include "nav.php"; ?>

<div class="container my-5">
    <p class="display-5 text-lead text-uppercase">Login to Book Appointments</p>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" class="p-4 border rounded bg-light shadow col-6">
        <div class="mb-3">
            <label>Email*</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password*</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Login</button>
        <p class="mt-2">Don't have an account? <a href="signup.php">Sign up</a></p>
    </form>
</div>

<?php include "footer.php"; ?>