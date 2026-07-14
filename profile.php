<?php

require_once 'includes/auth.php';

requireCustomer();

$pageTitle = "My Profile";

$user = currentUser();

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([currentUserId()]);

$userData = $stmt->fetch();

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($name === "" || $phone === "") {

        $error = "Please fill all required fields.";

    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {

        $error = "Enter a valid 10 digit mobile number.";

    } else {

        $update = $pdo->prepare("
            UPDATE users
            SET name = ?, phone = ?
            WHERE id = ?
        ");

        if ($update->execute([$name, $phone, currentUserId()])) {

            $_SESSION["user"]["name"] = $name;
            $_SESSION["user"]["phone"] = $phone;

            $stmt->execute([currentUserId()]);
            $userData = $stmt->fetch();

            $success = "Profile updated successfully.";

        } else {

            $error = "Unable to update profile.";

        }
    }
}

require_once 'includes/header.php';
?>

<section class="profile-section">

    <div class="container">

        <div class="profile-card">

            <h1>My Profile</h1>

            <?php if ($success != "") : ?>

                <div class="alert alert-success">
                    <?= e($success) ?>
                </div>

            <?php endif; ?>

            <?php if ($error != "") : ?>

                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <form method="post">

                <div class="form-group">

                    <label>Full Name</label>

                    <input
                        type="text"
                        name="name"
                        value="<?= e($userData["name"]) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        value="<?= e($userData["email"]) ?>"
                        readonly
                    >

                </div>

                <div class="form-group">

                    <label>Mobile Number</label>

                    <input
                        type="text"
                        name="phone"
                        maxlength="10"
                        value="<?= e($userData["phone"]) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Role</label>

                    <input
                        type="text"
                        value="<?= ucfirst(e($userData["role"])) ?>"
                        readonly
                    >

                </div>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Update Profile
                </button>

            </form>

        </div>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>