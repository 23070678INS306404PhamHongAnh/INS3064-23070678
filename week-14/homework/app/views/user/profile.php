<form class="panel" method="post">
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<h1><?= e($user['username']) ?></h1>
<p>Registered <?= e($user['created_at']) ?></p>
<label>Email<input type="email" name="email" required maxlength="100" value="<?= e($_POST['email'] ?? $user['email']) ?>"></label>
<button>Update email</button> <a href="?route=change-password">Change password</a>
</form>
