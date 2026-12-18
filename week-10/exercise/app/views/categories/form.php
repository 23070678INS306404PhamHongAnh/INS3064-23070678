<form class="panel" method="post" enctype="multipart/form-data">
<label>Name<input required name="name" maxlength="100" value="<?= e($data['name'] ?? '') ?>"></label>
<label>Description<textarea name="description" maxlength="5000"><?= e($data['description'] ?? '') ?></textarea></label>
<button>Save</button> <a href="?route=categories">Cancel</a></form>
