<form class="panel" method="post">
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<h1>Sign in</h1>
<label>Username or email<input name="login" required autocomplete="username" value="<?= e($_POST['login'] ?? '') ?>"></label>
<label>Password<input name="password" type="password" autocomplete="current-password" required></label>
<label><input type="checkbox" name="remember"> Remember me for 30 days</label>
<button>Sign in</button> <a href="?route=register">Create account</a>
</form>
