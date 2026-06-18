// public/js/pos.js
// jQuery-based POS frontend cart: temporary storage in localStorage
;(function($){
    const STORAGE_KEY = 'pos_cart_v1';

    function formatCurrency(n){ return parseFloat(n||0).toFixed(2) + ' MRU'; }

    const $productSelect = $('#productSelect');
    const $productQty = $('#productQty');
    const $addProductBtn = $('#addProductBtn');
    const $productsTableBody = $('#productsTable tbody');

    const $serviceSelect = $('#serviceSelect');
    const $addServiceBtn = $('#addServiceBtn');
    const $servicesTableBody = $('#servicesTable tbody');

    const $totalProductsEl = $('#totalProducts');
    const $totalServicesEl = $('#totalServices');
    const $grandTotalEl = $('#grandTotal');

    const $posForm = $('#posForm');
    const $saveSaleBtn = $('#saveSaleBtn');

    let cart = { products: [], services: [] };

    function loadCart(){
        try{
            const raw = localStorage.getItem(STORAGE_KEY);
            if(raw) cart = JSON.parse(raw);
        }catch(e){ cart = { products:[], services:[] }; }
    }

    function saveCart(){
        try{ localStorage.setItem(STORAGE_KEY, JSON.stringify(cart)); }catch(e){}
    }

    function findProduct(id){ return cart.products.find(p=>p.id == id); }
    function findService(id){ return cart.services.find(s=>s.id == id); }

    function renderTables(){
        $productsTableBody.empty();
        cart.products.forEach((p, pidx) => {
            const subtotal = (parseFloat(p.prix) * parseInt(p.qty)).toFixed(2);
            const $tr = $(
                `
                <tr>
                    <td>
                        ${p.nom}
                        <input type="hidden" name="products[${pidx}][id]" value="${p.id}">
                        <input type="hidden" name="products[${pidx}][nom]" value="${p.nom}">
                    </td>
                    <td class="text-end">
                        <input type="number" step="0.01" name="products[${pidx}][prix]" class="form-control form-control-sm item-price-edit" value="${parseFloat(p.prix).toFixed(2)}" style="width:100px;margin-left:auto">
                    </td>
                    <td class="text-end"><input type="number" name="products[${pidx}][qty]" class="form-control form-control-sm item-qty" value="${p.qty}" min="1" max="${p.stock}" style="width:90px;margin-left:auto"></td>
                    <td class="text-end"><span class="item-subtotal">${subtotal}</span></td>
                    <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-remove">Retirer</button></td>
                </tr>`);
            $productsTableBody.append($tr);
        });

        $servicesTableBody.empty();
        cart.services.forEach((s, sidx) => {
            const $tr = $(`
                <tr>
                    <td>
                        ${s.nom}
                        <input type="hidden" name="services[${sidx}][id]" value="${s.id}">
                        <input type="hidden" name="services[${sidx}][nom]" value="${s.nom}">
                    </td>
                    <td class="text-end">
                        <input type="number" step="0.01" name="services[${sidx}][prix]" class="form-control form-control-sm service-price-edit" value="${parseFloat(s.prix).toFixed(2)}" style="width:100px;margin-left:auto">
                    </td>
                    <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-service">Retirer</button></td>
                </tr>`);
            $servicesTableBody.append($tr);
        });

        updateTotals();
        // update cart badge and offcanvas summary
        $('#cartCount').text(cart.products.length + cart.services.length);
        renderCartOffcanvas();
        updateProductTileSelection();
    }

    // initialize product search (Select2 AJAX)
    function initProductSearch(){
        if(!$.fn.select2) return;
        $('#productSearch').select2({
            placeholder: 'Rechercher un produit...',
            minimumInputLength: 1,
            ajax: {
                url: '/api/products',
                dataType: 'json',
                delay: 250,
                data: function(params){ return { q: params.term, page: params.page || 1 }; },
                processResults: function(data, params){
                    params.page = params.page || 1;
                    return { results: data.items, pagination: { more: data.more } };
                }
            },
            templateResult: function(item){ if(!item.id) return item.text; return $(`<div style="display:flex;align-items:center"><img src="${item.thumb}" style="width:40px;height:40px;object-fit:cover;border-radius:6px;margin-right:8px"> <div>${item.text}</div></div>`)[0]; },
            templateSelection: function(item){ return item.text || item.nom; },
            escapeMarkup: function(m){ return m; }
        }).on('select2:select', function(e){
            const data = e.params.data;
            const item = { id: data.id, nom: data.nom, prix: data.prix, stock: data.stock };
            // ensure the product page is visible and scroll to the tile
            try{ showProductPageForProductId(data.id); }catch(e){}
            addProductToCart(item, 1);
            // clear selection
            setTimeout(()=> { $('#productSearch').val(null).trigger('change'); }, 50);
        });
    }

    function updateProductTileSelection(){
        try{
            // clear all
            $('.product-card').removeClass('selected');
            // highlight those in cart
            cart.products.forEach(p => {
                const selector = `.product-card[data-id="${p.id}"]`;
                $(selector).addClass('selected');
            });
        }catch(e){ /* ignore in non-browser contexts */ }
    }

    // Simple client-side pagination for the product grid
    const PRODUCTS_PER_PAGE = 8;
    let currentProductPage = 1;
    let totalProductPages = 1;

    function paginateProducts(){
        const $cols = $('#productGrid > div');
        const total = $cols.length;
        totalProductPages = Math.max(1, Math.ceil(total / PRODUCTS_PER_PAGE));
        if(currentProductPage > totalProductPages) currentProductPage = totalProductPages;
        // hide all
        $cols.hide();
        // show current page
        const start = (currentProductPage - 1) * PRODUCTS_PER_PAGE;
        const end = start + PRODUCTS_PER_PAGE;
        $cols.slice(start, end).show();
        renderProductPager();
    }

    function showProductPage(page){
        const $cols = $('#productGrid > div');
        if($cols.length === 0) return;
        currentProductPage = Math.max(1, Math.min(page, totalProductPages));
        const start = (currentProductPage - 1) * PRODUCTS_PER_PAGE;
        const end = start + PRODUCTS_PER_PAGE;
        $cols.hide().slice(start, end).show();
        renderProductPager();
    }

    function renderProductPager(){
        const $pager = $('#productPager');
        $pager.empty();
        if(totalProductPages <= 1) return;
        // prev
        const $prev = $(`<button type="button" class="btn btn-sm btn-outline-secondary">&laquo;</button>`);
        $prev.prop('disabled', currentProductPage === 1).on('click', function(){ showProductPage(currentProductPage - 1); });
        $pager.append($prev);
        // pages
        for(let i=1;i<=totalProductPages;i++){
            const cls = (i===currentProductPage)? 'btn-accent' : 'btn-outline-secondary';
            const $btn = $(`<button type="button" class="btn btn-sm ${cls}">${i}</button>`);
            (function(p){ $btn.on('click', function(){ showProductPage(p); }); })(i);
            $pager.append($btn);
        }
        // next
        const $next = $(`<button type="button" class="btn btn-sm btn-outline-secondary">&raquo;</button>`);
        $next.prop('disabled', currentProductPage === totalProductPages).on('click', function(){ showProductPage(currentProductPage + 1); });
        $pager.append($next);
    }

    function showProductPageForProductId(id){
        const $cols = $('#productGrid > div');
        const $targetCol = $cols.filter(function(){ return $(this).find(`.product-card[data-id="${id}"]`).length > 0; }).first();
        if(!$targetCol.length) return;
        const idx = $cols.index($targetCol);
        const page = Math.floor(idx / PRODUCTS_PER_PAGE) + 1;
        showProductPage(page);
        scrollToProductTile(id);
    }

    function scrollToProductTile(id){
        const $card = $(`.product-card[data-id="${id}"]`);
        if(!$card.length) return;
        const $container = $('#productGrid');
        try{
            const containerTop = $container.offset().top;
            const cardTop = $card.offset().top;
            const scrollTop = $(window).scrollTop() + (cardTop - containerTop) - 20;
            $('html,body').animate({ scrollTop: scrollTop }, 300);
        }catch(e){ /* ignore */ }
        // briefly flash selection
        $card.addClass('selected');
        setTimeout(()=>{ $card.removeClass('selected'); updateProductTileSelection(); }, 1400);
    }

    // Preview helpers: show estimated line totals before adding
    function updateProductPreview(){
        const $opt = $productSelect.find(':selected');
        const prix = parseFloat($opt.data('prix') || 0);
        let qty = parseInt($productQty.val()) || 1;
        if(qty < 1) qty = 1;
        $('#productPreview').text(formatCurrency(prix * qty));
    }

    function updateServicePreview(){
        const $opt = $serviceSelect.find(':selected');
        const prix = parseFloat($opt.data('prix') || 0);
        $('#servicePreview').text(formatCurrency(prix));
    }

    function renderCartOffcanvas(){
        const $cartItems = $('#cartItems');
        if(!$cartItems.length) return;
        $cartItems.empty();
        let total = 0;
        cart.products.forEach(p => {
            const st = (parseFloat(p.prix) * parseInt(p.qty)).toFixed(2);
            total += parseFloat(st);
            $cartItems.append(`<div class="d-flex justify-content-between"><div>${p.nom} x${p.qty}</div><div>${formatCurrency(parseFloat(st))}</div></div>`);
        });
            cart.services.forEach(s => { total += parseFloat(s.prix); $cartItems.append(`<div class="d-flex justify-content-between"><div>${s.nom}</div><div>${formatCurrency(parseFloat(s.prix))}</div></div>`); });
        $('#cartTotal').text(formatCurrency(total));
    }

    function updateTotals(){
        let totalProducts = 0;
        cart.products.forEach(p => { totalProducts += (parseFloat(p.prix) * parseInt(p.qty)); });
            let totalServices = 0;
            cart.services.forEach(s => { totalServices += parseFloat(s.prix); });

        $totalProductsEl.text(formatCurrency(totalProducts));
        $totalServicesEl.text(formatCurrency(totalServices));
        $grandTotalEl.text(formatCurrency(totalProducts + totalServices));
    }

    function addProduct(){
        const $opt = $productSelect.find(':selected');
        if(!$opt.val()){ showToast('Veuillez choisir un produit.', 'danger'); return; }
        const id = $opt.val();
        const nom = $opt.data('name') || $opt.text();
        const prix = parseFloat($opt.data('prix') || 0);
        const stock = parseInt($opt.data('stock') || 0);
        let qty = parseInt($productQty.val()) || 1;
        if(qty < 1) qty = 1;

        addProductToCart({ id, nom, prix, stock }, qty);
    }

    function addProductToCart(item, qty){
        const id = item.id;
        const nom = item.nom;
        const prix = parseFloat(item.prix || 0);
        const stock = parseInt(item.stock || 0);
        if(qty < 1) qty = 1;

        const existing = findProduct(id);
        if(existing){
            const newQty = existing.qty + qty;
            if(newQty > stock){ showToast('Quantité demandée supérieure au stock disponible.', 'danger'); return; }
            existing.qty = newQty;
        } else {
            if(qty > stock){ showToast('Quantité demandée supérieure au stock disponible.', 'danger'); return; }
            cart.products.push({ id: id, nom: nom, prix: prix, qty: qty, stock: stock });
        }
        saveCart(); renderTables();
        showToast(`${nom} ajouté (${qty})`, 'success');
    }

    function addService(){
        const $opt = $serviceSelect.find(':selected');
        if(!$opt.val()){ showToast('Veuillez choisir un service.', 'danger'); return; }
        const id = $opt.val();
        const nom = $opt.data('name') || $opt.text();
        const prix = parseFloat($opt.data('prix') || 0);

        const existing = findService(id);
        if(existing){ showToast('Service déjà ajouté.', 'info'); return; }
            cart.services.push({ id: id, nom: nom, prix: prix });
        saveCart(); renderTables();
        showToast(`${nom} ajouté`, 'success');
    }

    // event bindings
    $(document).on('click', '#addProductBtn', function(e){ e.preventDefault(); addProduct(); });
    // click on product tile to add one
    $(document).on('click', '.product-card', function(e){
        e.preventDefault();
        const $c = $(this);
        const item = {
            id: $c.data('id'),
            nom: $c.data('name'),
            prix: $c.data('prix'),
            stock: $c.data('stock')
        };
        addProductToCart(item, 1);
        // selection state will be synced by renderTables -> updateProductTileSelection
    });
    $(document).on('click', '#addServiceBtn', function(e){ e.preventDefault(); addService(); });

    // preview bindings
    $productSelect.on('change', updateProductPreview);
    $productQty.on('input', updateProductPreview);
    $serviceSelect.on('change', updateServicePreview);

    // delegate qty change and price change for products
    $productsTableBody.on('input', '.item-qty', function(){
        const $row = $(this).closest('tr');
        const idx = $row.index();
        let q = parseInt($(this).val()) || 0;
        const max = parseInt($(this).attr('max')) || 0;
        if(max && q > max){ q = max; $(this).val(q); }
        if(q <= 0) q = 1; $(this).val(q);
        if(cart.products[idx]){ cart.products[idx].qty = q; saveCart(); renderTables(); }
    });

    $productsTableBody.on('input', '.item-price-edit', function(){
        const $row = $(this).closest('tr');
        const idx = $row.index();
        let p = parseFloat($(this).val().replace(',', '.')) || 0;
        if(p < 0) p = 0;
        if(cart.products[idx]){
            cart.products[idx].prix = p;
            saveCart();
            // Update subtotal only without redrawing whole table
            const qty = parseInt(cart.products[idx].qty) || 1;
            const subtotal = (p * qty).toFixed(2);
            $row.find('.item-subtotal').text(subtotal);
            updateTotals();
        }
    });

    $productsTableBody.on('click', '.btn-remove', function(){
        const idx = $(this).closest('tr').index();
        cart.products.splice(idx,1); saveCart(); renderTables();
    });

    $servicesTableBody.on('input', '.service-price-edit', function(){
        const $row = $(this).closest('tr');
        const idx = $row.index();
        let p = parseFloat($(this).val().replace(',', '.')) || 0;
        if(p < 0) p = 0;
        if(cart.services[idx]){
            cart.services[idx].prix = p;
            saveCart();
            // Just update totals without redrawing whole table
            updateTotals();
        }
    });

    $servicesTableBody.on('click', '.btn-remove-service', function(){
        const idx = $(this).closest('tr').index();
        cart.services.splice(idx,1); saveCart(); renderTables();
    });

    $posForm.on('submit', function(e){
        if(cart.products.length === 0 && cart.services.length === 0){ e.preventDefault(); showToast('Ajoutez au moins un produit ou un service.', 'danger'); return; }
        // ensure hidden inputs exist (renderTables already added them)
        $saveSaleBtn.prop('disabled', true).text('Enregistrement...');
    });

    // Toast helper
    function showToast(message, type='info'){
        const id = 't'+Date.now();
        const toastClass = (type==='success')? 'text-bg-success' : (type==='danger')? 'text-bg-danger' : 'text-bg-light';
        const $t = $(
            `<div id="${id}" class="toast ${toastClass}" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>`);
        $('#posToasts').append($t);
        const toastEl = document.getElementById(id);
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
        $t.on('hidden.bs.toast', function(){ $(this).remove(); });
    }

    // init
    $(function(){
        // initialize Select2 if available
        if($.fn.select2){
            $productSelect.select2({ placeholder: '-- Choisir un produit --', width: '100%' });
            $serviceSelect.select2({ placeholder: '-- Choisir un service --', width: '100%' });
            initProductSearch();
        }
        loadCart();
        renderTables();
        // setup client-side pagination for product tiles
        try{ paginateProducts(); }catch(e){}
        updateProductPreview();
        updateServicePreview();
    });

})(jQuery);
