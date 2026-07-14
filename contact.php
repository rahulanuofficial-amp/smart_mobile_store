<?php

$pageTitle = "Contact Us";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        $name === "" ||
        $email === "" ||
        $subject === "" ||
        $message === ""
    ) {

        $error = "Please fill all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $success = "Your message has been sent successfully.";

    }
}

require_once "includes/header.php";
?>

<section class="contact-section">

    <div class="container">

        <div class="contact-wrapper">

            <div class="contact-info">

                <h1>Contact Us</h1>

                <p>
                    We'd love to hear from you. Contact us for product information,
                    order support or any other queries.
                </p>

                <div class="contact-item">
                    <strong>Email</strong>
                    <p>support@smartmobilestore.com</p>
                </div>

                <div class="contact-item">
                    <strong>Phone</strong>
                    <p>+91 9876543210</p>
                </div>

                <div class="contact-item">
                    <strong>Address</strong>
                    <p>Smart Mobile Store, India</p>
                </div>

            </div>

            <div class="contact-form">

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
                            value="<?= e($_POST["name"] ?? "") ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Email Address</label>

                        <input
                            type="email"
                            name="email"
                            value="<?= e($_POST["email"] ?? "") ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Subject</label>

                        <input
                            type="text"
                            name="subject"
                            value="<?= e($_POST["subject"] ?? "") ?>"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Message</label>

                        <textarea
                            name="message"
                            rows="6"
                            required
                        ><?= e($_POST["message"] ?? "") ?></textarea>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Send Message
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>