<?php
needRole(['Owner', 'Admin', 'Kasir']);
$menus = $pdo->query('SELECT * FROM menus ORDER BY kategori, nama_menu')->fetchAll();
$soldOutCount = count(array_filter($menus, static fn($menu) => (int) $menu['stok'] === 0));
?>
<style>
.menu-picker-title{display:flex;align-items:end;justify-content:space-between;gap:16px;margin:22px 0 12px}
.menu-picker-title h2{margin:0}
.menu-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(205px,1fr));gap:13px}
.menu-card{position:relative;display:flex;flex-direction:column;min-height:176px;padding:17px;border:1px solid #e5e7dc;border-radius:15px;background:linear-gradient(145deg,#fffefa,#f8f8f1);box-shadow:0 5px 18px rgba(39,55,44,.045);transition:transform .16s,box-shadow .16s,border-color .16s}
.menu-card:hover{transform:translateY(-3px);border-color:#c6d5c4;box-shadow:0 12px 24px rgba(39,55,44,.1)}
.menu-card.sold-out{opacity:.72;background:#f3f2ed;border-color:#e2e0d8}
.menu-card.sold-out:hover{transform:none;box-shadow:0 5px 18px rgba(39,55,44,.045)}
.add-menu:disabled{background:#eceae4;color:#777d75;border-color:#e1dfd8;cursor:not-allowed;box-shadow:none}
.stock-alert{margin:0 0 14px;padding:12px 14px;border:1px solid #f0d9b6;border-radius:11px;background:#fff7e9;color:#805a27;font-size:13px}
.menu-card-top{display:flex;justify-content:space-between;align-items:center}
.menu-card-icon{width:39px;height:39px;border-radius:12px;display:grid;place-items:center;background:#e9efe6;font-size:20px}
.menu-category{font-size:10px;letter-spacing:.7px;text-transform:uppercase;font-weight:700;color:#78877a;background:#f0f2eb;border-radius:20px;padding:5px 9px}
.menu-card-name{margin:15px 0 2px;font:600 18px/1.2 Georgia,serif;color:#314c3a}
.menu-card-price{font-size:15px;font-weight:700;color:#466b50}
.menu-card-stock{margin-top:4px;font-size:12px;color:#858d82}
.menu-card .add-menu{margin-top:auto;width:100%;padding:9px;margin-top:13px}
.cart-row{display:grid;grid-template-columns:minmax(170px,2fr) minmax(110px,.8fr) minmax(120px,1fr) auto;gap:13px;align-items:end;padding:12px 0;border-bottom:1px solid #eeede6}
.cart-name{padding-bottom:12px;font-weight:650;color:#354f3d}
.cart-name small{display:block;margin-top:3px;font-size:12px;font-weight:400;color:#858d82}
.cart-qty{max-width:130px}
.empty-cart{padding:22px 14px;text-align:center;color:#858d82;background:#f8f8f3;border-radius:12px}
@media(max-width:650px){.menu-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.menu-card{min-height:165px;padding:13px}.menu-card-name{font-size:16px}.menu-card-stock{font-size:11px}.cart-row{grid-template-columns:1fr 100px auto;gap:8px}.cart-name{grid-column:1/-1;padding-bottom:0}.cart-qty{max-width:none}.menu-picker-title{align-items:start;flex-direction:column}}
</style>

<h1>Transaksi Baru</h1>
<form method="post" id="sale">
    <input type="hidden" name="csrf" value="<?=e(csrf())?>">
    <input type="hidden" name="action" value="transaction">

    <div class="card">
        <label>Nama pelanggan
            <input name="nama_pelanggan" required maxlength="100" placeholder="Nama pelanggan">
        </label>

        <div class="menu-picker-title">
            <div>
                <h2>Pilih menu</h2>
                <div class="muted">Tekan tombol di kartu menu untuk menambahkannya ke pesanan.</div>
            </div>
        </div>
        <?php if (!$menus): ?>
            <div class="stock-alert">Belum ada menu yang terdaftar. Tambahkan menu terlebih dahulu.</div>
        <?php else: ?>
            <?php if ($soldOutCount > 0): ?>
                <div class="stock-alert">⚠ Ada <?=$soldOutCount?> menu dengan <strong>stok habis</strong>. Menu tersebut tidak dapat ditambahkan ke transaksi.</div>
            <?php endif; ?>
            <div class="menu-grid">
                <?php foreach ($menus as $menu): ?>
                    <?php $icon = $menu['kategori'] === 'Kopi' ? '☕' : ($menu['kategori'] === 'Makanan' ? '🥐' : '🍵'); ?>
                    <?php $outOfStock = (int) $menu['stok'] === 0; ?>
                    <article class="menu-card<?=$outOfStock ? ' sold-out' : ''?>">
                        <div class="menu-card-top">
                            <span class="menu-card-icon" aria-hidden="true"><?=$icon?></span>
                            <span class="menu-category"><?=e($menu['kategori'])?></span>
                        </div>
                        <h3 class="menu-card-name"><?=e($menu['nama_menu'])?></h3>
                        <div class="menu-card-price"><?=rupiah($menu['harga'])?></div>
                        <div class="menu-card-stock"><?=$outOfStock ? '<strong>Stok habis</strong>' : 'Stok tersedia: '.e($menu['stok'])?></div>
                        <button type="button" class="soft add-menu" <?=$outOfStock ? 'disabled' : ''?>
                            data-id="<?=e($menu['id'])?>"
                            data-name="<?=e($menu['nama_menu'])?>"
                            data-price="<?=e($menu['harga'])?>"
                            data-stock="<?=e($menu['stok'])?>"><?=$outOfStock ? 'Stok Habis' : '+ Tambah Item'?></button>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Item pesanan</h2>
        <div id="items"><div class="empty-cart" id="empty-cart">Belum ada item. Pilih menu dari kartu di atas.</div></div>
        <div class="right total" style="margin-top:18px">Total: <span id="grand">Rp 0</span></div>
    </div>
    <button class="primary" type="submit">Simpan Transaksi</button>
</form>

<template id="cart-template">
    <div class="cart-row">
        <input type="hidden" name="menu_id[]">
        <div class="cart-name"><span class="item-name"></span><small class="item-stock"></small></div>
        <label class="cart-qty">Jumlah
            <input name="jumlah[]" type="number" min="1" value="1" required>
        </label>
        <div><small class="muted">Subtotal</small><div class="subtotal">Rp 0</div></div>
        <button class="danger no-print remove-item" type="button">Hapus</button>
    </div>
</template>

<script>
const cart = document.querySelector('#items');
const template = document.querySelector('#cart-template');
const formatter = new Intl.NumberFormat('id-ID');

function money(value) {
    return 'Rp ' + formatter.format(value);
}

function updateTotal() {
    let total = 0;
    cart.querySelectorAll('.cart-row').forEach((row) => {
        const quantity = Number(row.querySelector('[name="jumlah[]"]').value) || 0;
        const price = Number(row.dataset.price);
        const subtotal = price * quantity;
        total += subtotal;
        row.querySelector('.subtotal').textContent = money(subtotal);
    });
    document.querySelector('#grand').textContent = money(total);
    const empty = document.querySelector('#empty-cart');
    if (empty) empty.hidden = cart.querySelectorAll('.cart-row').length > 0;
}

document.querySelectorAll('.add-menu').forEach((button) => {
    button.addEventListener('click', () => {
        const {id, name, price, stock} = button.dataset;
        const existing = [...cart.querySelectorAll('.cart-row')].find((row) => row.dataset.id === id);
        if (existing) {
            const quantity = existing.querySelector('[name="jumlah[]"]');
            if (Number(quantity.value) >= Number(stock)) {
                alert('Jumlah ' + name + ' sudah mencapai stok yang tersedia.');
                return;
            }
            quantity.value = Number(quantity.value) + 1;
            updateTotal();
            return;
        }

        const row = template.content.firstElementChild.cloneNode(true);
        row.dataset.id = id;
        row.dataset.price = price;
        row.dataset.stock = stock;
        row.querySelector('[name="menu_id[]"]').value = id;
        row.querySelector('.item-name').textContent = name;
        row.querySelector('.item-stock').textContent = money(price) + ' · stok ' + stock;
        const quantity = row.querySelector('[name="jumlah[]"]');
        quantity.max = stock;
        quantity.addEventListener('input', updateTotal);
        row.querySelector('.remove-item').addEventListener('click', () => {
            row.remove();
            updateTotal();
        });
        cart.append(row);
        updateTotal();
    });
});

document.querySelector('#sale').addEventListener('submit', (event) => {
    const rows = [...cart.querySelectorAll('.cart-row')];
    if (!rows.length) {
        event.preventDefault();
        alert('Pilih minimal satu menu dari daftar.');
        return;
    }
    for (const row of rows) {
        const quantity = Number(row.querySelector('[name="jumlah[]"]').value);
        if (quantity < 1 || quantity > Number(row.dataset.stock)) {
            event.preventDefault();
            alert('Jumlah ' + row.querySelector('.item-name').textContent + ' melebihi stok yang tersedia.');
            return;
        }
    }
});
</script>
