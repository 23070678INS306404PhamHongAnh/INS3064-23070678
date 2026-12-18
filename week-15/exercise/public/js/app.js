/* Keep the existing server-rendered controls if jQuery cannot load. */
if (window.jQuery) jQuery(function ($) {
    const dialog = document.querySelector('#editor');
    if (!dialog || !dialog.showModal) return;

    const token = $('#new-product input[name=csrf]').val();
    const fallbackError = 'Something went wrong. Please try again.';
    let timer, pending;

    function notice(message, error = false) {
        $(dialog.open ? '#issues' : '#notice').attr('class', error ? 'error' : 'notice').text(message);
    }

    $(document).ajaxStart(() => $('#live h1,#heading').addClass('busy'))
        .ajaxStop(() => $('#live h1,#heading').removeClass('busy'));

    function request(route, options, done) {
        return $.ajax({
            url: 'index.php?route=api/' + route,
            dataType: 'json',
            timeout: 15000,
            headers: {'X-Requested-With':'XMLHttpRequest', 'X-CSRF-Token':token},
            ...options
        }).done(response => {
            if (!response || response.success !== true || !('data' in response)) {
                notice(fallbackError, true);
                return;
            }
            done(response.data, response.message);
        }).fail((xhr, status) => {
            if (status === 'abort') return;
            const result = xhr.responseJSON;
            const fields = Object.values(result?.errors || {}).join(' ');
            notice(fields || result?.message || fallbackError, true);
        });
    }

    // Construct DOM nodes with text() so product names never become HTML.
    function row(product) {
        const tr = $('<tr>');
        const picture = $('<td>').appendTo(tr);
        if (product.image) {
            $('<img>').attr({src:'uploads/' + encodeURIComponent(product.image), alt:product.name}).appendTo(picture);
        } else picture.text('—');
        [product.name, product.category || 'Uncategorized', product.price].forEach(value => {
            $('<td>').text(value).appendTo(tr);
        });
        const actions = $('<td>').appendTo(tr);
        $('<a>').attr('href','?route=products/edit&id=' + product.id).text('Edit').appendTo(actions);
        $('<button>').addClass('danger').text('Delete').on('click', function () {
            if (!window.confirm('Delete ' + product.name + '?')) return;
            const button = $(this).prop('disabled', true);
            request('products/' + product.id, {method:'DELETE'}, (_, message) => {
                tr.fadeOut(220, () => {
                    tr.remove();
                    loadProducts();
                });
                notice(message);
            }).always(() => button.prop('disabled', false));
        }).appendTo(actions);
        return tr;
    }

    function loadProducts() {
        clearTimeout(timer);
        pending?.abort();
        const data = {search:$('#query').val(), category_id:$('#category').val()};
        pending = request('products', {data}, products => {
            if (!Array.isArray(products)) return notice(fallbackError, true);
            const rows = $('#rows').empty();
            products.forEach(product => rows.append(row(product)));
            if (!products.length) rows.append($('<tr>').append($('<td colspan="5">').text('No matching products.')));
        });
    }

    $('#fallback').hide();
    $('#live').prop('hidden',false);
    $('#query').val($('#fallback input[name=q]').val());
    request('categories', {}, categories => {
        if (!Array.isArray(categories)) return notice(fallbackError, true);
        categories.forEach(c => {
            $('#category,#new-product select').append($('<option>').val(c.id).text(c.name));
        });
        const initial = $('#fallback select').val();
        if (initial && initial !== '0') $('#category').val(initial);
        loadProducts();
    });
    $('#query').on('input', () => {
        clearTimeout(timer);
        pending?.abort();
        timer = setTimeout(loadProducts, 300);
    });
    $('#category').on('change', loadProducts);
    $('#clear').on('click', () => {
        $('#query,#category').val('');
        loadProducts();
    });
    $('#add').on('click', () => {
        $('#issues').empty();
        dialog.showModal();
    });
    $('#cancel').on('click', () => dialog.close());
    $('#new-product').on('submit', function (event) {
        event.preventDefault();
        const button = $(this).find('button').prop('disabled', true);
        request('products', {
            method:'POST', data:new FormData(this), processData:false, contentType:false
        }, (data, message) => {
            if (!data?.product) return notice(fallbackError, true);
            this.reset();
            dialog.close();
            $('#clear').trigger('click');
            notice(message);
        }).always(() => button.prop('disabled', false));
    });
});

if (window.jQuery) jQuery(function ($) {
    const guide = $('#guide').prop('hidden',false);
    const tabs = guide.find('[role=tab]');
    tabs.on('click', function () {
        tabs.attr('aria-selected','false');
        $(this).attr('aria-selected','true');
        guide.find('[role=tabpanel]').prop('hidden', true);
        $('#' + this.getAttribute('aria-controls')).prop('hidden',false);
    });
    tabs.on('keydown', function (event) {
        if (['ArrowLeft','ArrowRight'].includes(event.key)) {
            tabs.not(this).trigger('focus').trigger('click');
        }
    });
    const questions = guide.find('[aria-expanded]');
    questions.on('click', function () {
        const open = $(this).attr('aria-expanded') === 'false';
        questions.attr('aria-expanded','false');
        $('#tips p').prop('hidden',true);
        $(this).attr('aria-expanded',String(open));
        $('#' + this.getAttribute('aria-controls')).prop('hidden',!open);
    });
});
