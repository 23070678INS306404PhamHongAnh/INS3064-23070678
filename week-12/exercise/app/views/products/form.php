<form class="panel" method="post" enctype="multipart/form-data">
<label>Name<input required name="name" maxlength="200" value="<?= e($data['name'] ?? '') ?>"></label>
<label>Description<textarea name="description" maxlength="5000"><?= e($data['description'] ?? '') ?></textarea></label>
<label>Price (USD)<input required type="number" min="0" max="99999999.99" step=".01" name="price" value="<?= e($data['price'] ?? '') ?>"></label>
<label>Stock<input type="number" name="stock" required min="0" max="1000000" value="<?= e($data['stock'] ?? 0) ?>"></label>
<label>Category<select name="category_id">
<option value="">Uncategorized</option>
<?php foreach ($categories as $c): ?>
<option value="<?= e($c['id']) ?>" <?= ($data['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
<?php endforeach ?>
</select></label>
<?php if (!empty($old['image'])): ?><img src="uploads/<?= e($old['image']) ?>" alt="Current image"><?php endif ?>
<label>Image (JPEG, PNG or GIF, up to 2 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/gif"></label>
<button>Save</button> <a href="?route=products">Cancel</a></form>
