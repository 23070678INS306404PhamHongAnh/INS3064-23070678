<section id="live" hidden>
<div class="row"><h1>Products</h1><button id="add" type="button">Add product</button></div>
<div class="filter row">
<input id="query" aria-label="Live product search" placeholder="Search by name" type="search">
<select id="category" aria-label="Filter by category"><option value="">All categories</option></select>
<button id="clear" type="button">Clear</button>
</div>
<div id="notice" role="status"></div>
<div class="scroll">
<table><thead><tr><th>Image</th><th>Product</th><th>Category</th><th>Price (USD)</th><th>Actions</th></tr></thead>
<tbody id="rows"></tbody></table>
</div>
<dialog id="editor" aria-labelledby="heading">
<h2 id="heading">New product</h2>
<form id="new-product" method="post" enctype="multipart/form-data" action="?route=products/create" novalidate>
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<label>Name<input name="name" required maxlength="200"></label>
<label>Price (USD)<input name="price" type="number" min="0" step=".01" required></label>
<label>Category<select name="category_id"><option value="">Uncategorized</option></select></label>
<label>Description<textarea name="description" maxlength="5000"></textarea></label>
<label>Image up to 2 MB<input type="file" name="image" accept="image/jpeg,image/png,image/gif"></label>
<div role="alert" id="issues"></div>
<button>Save</button> <button type="button" id="cancel">Cancel</button>
</form></dialog>
</section>
