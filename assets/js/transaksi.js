// assets/js/transaksi.js — Pilih Ekspedisi & Hitung Total Pesanan (UI-008)
document.addEventListener('DOMContentLoaded', () => {
    const shipCards  = document.querySelectorAll('[data-ship-card]');
    const trxSummary = document.querySelector('[data-trx-subtotal]');
    if (!shipCards.length || !trxSummary) return;

    const sub = Number(trxSummary.dataset.trxSubtotal || 0);
    const fmtRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    shipCards.forEach((card) => {
        card.addEventListener('click', () => {
            shipCards.forEach((c) => c.classList.remove('active'));
            card.classList.add('active');
            const radio = card.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;

            const nama  = card.dataset.name || '';
            const tarif = Number(card.dataset.tarif || 0);
            const elNama  = document.querySelector('[data-ongkir-nama]');
            const elHarga = document.querySelector('[data-ongkir-harga]');
            const elTotal = document.querySelector('[data-trx-total]');
            if (elNama)  elNama.textContent = nama;
            if (elHarga) elHarga.textContent = fmtRp(tarif);
            if (elTotal) elTotal.textContent = fmtRp(sub + tarif);
        });
    });
});
