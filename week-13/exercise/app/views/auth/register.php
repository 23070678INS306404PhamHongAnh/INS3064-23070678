<form class="panel" method="post">
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<h1>Create account</h1>
<label>Username<input name="username" maxlength="50" required value="<?= e($_POST['username'] ?? '') ?>"></label>
<label>Email<input name="email" maxlength="100" type="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Password (8+ characters)<input name="password" type="password" minlength="8" required autocomplete="new-password"></label>
<label>Confirm password<input name="confirm" type="password" required autocomplete="new-password"></label>
<button>Register</button> <a href="?route=login">Sign in</a>
</form>
