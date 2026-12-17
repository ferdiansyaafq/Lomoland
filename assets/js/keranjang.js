// assets/js/keranjang.js — Pilih Semua & Hitung Ringkasan Keranjang (UI-007)
document.addEventListener('DOMContentLoaded', () => {
    const itemChecks = Array.from(document.querySelectorAll('[data-check-item]'));
    const allChecks  = Array.from(document.querySelectorAll('[data-check-all]'));
    if (!itemChecks.length) return;

    const layout = document.querySelector('.cart-layout');
    const minOngkir = Number(layout?.dataset.minOngkir || 18000);
    const fmtRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    const setTxt = (sel, txt) => { const el = document.querySelector(sel); if (el) el.textContent = txt; };

    const recalc = () => {
        let count = 0, subtotal = 0;
        itemChecks.forEach((chk) => {
            if (chk.checked) {
                count++;
                const row = chk.closest('[data-cart-item]');
                subtotal += Number(row.dataset.price) * Number(row.dataset.qty);
            }
        });
        setTxt('[data-selected-badge]', `${count} Produk Terpilih`);
        setTxt('[data-selected-short]', `${count} Terpilih`);
        setTxt('[data-total-label]',    `Total (${count} produk):`);
        setTxt('[data-total-produk]',   fmtRp(subtotal));
        setTxt('[data-summary-qty]',    `Total Harga (${count} barang)`);
        setTxt('[data-summary-sub]',    fmtRp(subtotal));
        setTxt('[data-summary-ongkir]', count > 0 ? `mulai dari ${fmtRp(minOngkir)}` : 'Rp 0');
        setTxt('[data-summary-grand]',  fmtRp(subtotal));

        const all = count === itemChecks.length;
        allChecks.forEach((c) => { c.checked = all; });
    };

    allChecks.forEach((c) => c.addEventListener('change', () => {
        itemChecks.forEach((ic) => { ic.checked = c.checked; });
        recalc();
    }));
    itemChecks.forEach((ic) => ic.addEventListener('change', recalc));
});
