<form class="panel" method="post">
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<h1>Change password</h1>
<label>Current password<input type="password" name="current" required autocomplete="current-password"></label>
<label>New password<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
<label>Confirm new password<input type="password" name="confirm" required autocomplete="new-password"></label>
<button>Save password</button>
</form>
