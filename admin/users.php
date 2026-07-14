<?php

require_once '../includes/auth.php';

requireAdminUser();

$pageTitle = "Manage Users";

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    if ($id !== currentUserId()) {

        $delete = $pdo->prepare("
            DELETE FROM users
            WHERE id = ?
        ");

        $delete->execute([$id]);
    }

    redirect(baseUrl("admin/users.php"));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) ($_POST["id"] ?? 0);
    $role = trim($_POST["role"] ?? "");

    if (
        in_array($role, ["admin", "customer"]) &&
        $id !== currentUserId()
    ) {

        $update = $pdo->prepare("
            UPDATE users
            SET role = ?
            WHERE id = ?
        ");

        $update->execute([
            $role,
            $id
        ]);
    }

    redirect(baseUrl("admin/users.php"));
}

$stmt = $pdo->query("
    SELECT
        id,
        name,
        email,
        phone,
        role,
        created_at
    FROM users
    ORDER BY id DESC
");

$users = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<section class="admin-section">

<div class="container">

<h1>Manage Users</h1>

<table class="admin-table">

<thead>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Role</th>
<th>Joined</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php if (!empty($users)) : ?>

<?php foreach ($users as $user) : ?>

<tr>

<td><?= $user["id"] ?></td>

<td><?= e($user["name"]) ?></td>

<td><?= e($user["email"]) ?></td>

<td><?= e($user["phone"]) ?></td>

<td>

<form method="post">

<input
type="hidden"
name="id"
value="<?= $user["id"] ?>"
>

<select name="role">

<option
value="customer"
<?= $user["role"] === "customer" ? "selected" : "" ?>
>
Customer
</option>

<option
value="admin"
<?= $user["role"] === "admin" ? "selected" : "" ?>
>
Admin
</option>

</select>

<?php if ($user["id"] != currentUserId()) : ?>

<button
type="submit"
class="btn btn-primary"
>
Update
</button>

<?php else : ?>

<span>Current User</span>

<?php endif; ?>

</form>

</td>

<td><?= date("d M Y", strtotime($user["created_at"])) ?></td>

<td>

<?php if ($user["id"] != currentUserId()) : ?>

<a
href="<?= baseUrl("admin/users.php?delete=" . $user["id"]) ?>"
class="btn btn-danger"
onclick="return confirm('Delete this user?')"
>
Delete
</a>

<?php else : ?>

-

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else : ?>

<tr>

<td colspan="7">

No users found.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</section>

<?php require_once '../includes/footer.php'; ?>