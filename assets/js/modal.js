// assets/js/modal.js — Modal Detail, Update, Tambah Produk, Dropdown, Toggle Password, Profil Alamat
document.addEventListener('DOMContentLoaded', () => {
    const formatDigits = (val) => {
        const num = String(val || '').replace(/[^0-9]/g, '');
        return num ? Number(num).toLocaleString('id-ID') : '';
    };

    // Auto-hide flash alert
    document.querySelectorAll('[data-autohide]').forEach((el) => {
        setTimeout(() => {
            el.style.transition = 'opacity .35s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 350);
        }, 4500);
    });

    // Konfirmasi aksi
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        const evt = el.tagName === 'FORM' ? 'submit' : 'click';
        el.addEventListener(evt, (e) => {
            if (!window.confirm(el.getAttribute('data-confirm'))) e.preventDefault();
        });
    });

    // Toggle password
    document.querySelectorAll('[data-toggle-pass]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const inp = btn.parentElement.querySelector('input');
            if (inp) inp.type = inp.type === 'password' ? 'text' : 'password';
        });
    });

    // Dropdown avatar admin
    document.querySelectorAll('[data-dropdown]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            btn.closest('.dropdown').classList.toggle('open');
        });
    });
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown.open').forEach((d) => d.classList.remove('open'));
    });

    // Format input rupiah
    document.querySelectorAll('[data-rupiah]').forEach((inp) => {
        inp.addEventListener('input', () => { inp.value = formatDigits(inp.value); });
    });

    // Nama file upload
    document.querySelectorAll('.file-input input[type="file"]').forEach((inp) => {
        inp.addEventListener('change', () => {
            const lbl = inp.parentElement.querySelector('[data-file-name]');
            if (lbl) lbl.textContent = inp.files[0] ? inp.files[0].name : 'Pilih file untuk mengubah gambar';
        });
    });

    // Auto-submit search saat dikosongkan
    document.querySelectorAll('[data-auto-submit]').forEach((inp) => {
        inp.addEventListener('search', () => inp.form.submit());
    });

    // Buka modal generik (Tambah Produk)
    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById(btn.dataset.openModal)?.classList.add('open');
        });
    });

    // Modal Update Produk (Admin UI-004)
    const modalEdit = document.getElementById('modal-edit-produk');
    const isiModalEdit = (data) => {
        if (!modalEdit) return;
        const f = modalEdit.querySelector('form');
        f.querySelector('[name="kode_produk"]').value = data.kode_produk || '';
        f.querySelector('[name="nama_produk"]').value = data.nama_produk || '';
        if (data.id_kategori) f.querySelector('[name="id_kategori"]').value = data.id_kategori;
        f.querySelector('[name="stok"]').value = data.stok ?? 0;
        f.querySelector('[name="harga"]').value = data.harga ? formatDigits(data.harga) : '';
        const lbl = f.querySelector('[data-file-name]');
        if (lbl) lbl.textContent = data.gambar ? data.gambar.split('/').pop() : 'Pilih file untuk mengubah gambar';
        modalEdit.classList.add('open');
    };
    document.querySelectorAll('[data-open-edit]').forEach((btn) => {
        btn.addEventListener('click', () => isiModalEdit(JSON.parse(btn.dataset.openEdit)));
    });
    if (modalEdit && modalEdit.dataset.reopen) {
        isiModalEdit(JSON.parse(modalEdit.dataset.reopen));
    }

    const modalTambah = document.getElementById('modal-tambah-produk');
    if (modalTambah && modalTambah.dataset.reopen) {
        modalTambah.classList.add('open');
    }

    // Modal Detail Produk (Customer UI-006)
    const modalDetail = document.getElementById('modal-detail');
    if (modalDetail) {
        let maxStok = 1;
        const qtyInp = modalDetail.querySelector('[data-d-qty]');

        document.querySelectorAll('[data-open-detail]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const d = JSON.parse(btn.dataset.openDetail);
                maxStok = Math.max(1, Number(d.stok || 0));
                modalDetail.querySelector('[data-d-img]').src = d.gambar;
                modalDetail.querySelector('[data-d-title]').textContent = d.nama_produk;
                modalDetail.querySelector('[data-d-stok-sub]').textContent = d.stok > 0 ? `${d.stok} stok tersisa` : 'Stok Habis';
                modalDetail.querySelector('[data-d-kat]').textContent = d.nama_kategori;
                modalDetail.querySelector('[data-d-stok-val]').textContent = d.stok > 0 ? `${d.stok} unit tersedia` : 'Habis';
                modalDetail.querySelector('[data-d-harga]').textContent = d.harga_fmt;
                modalDetail.querySelector('[data-d-kode-input]').value = d.kode_produk;

                qtyInp.value = 1;
                qtyInp.max = maxStok;
                const habis = d.stok <= 0;
                modalDetail.querySelector('[data-d-btn-cart]').disabled = habis;
                modalDetail.querySelector('[data-d-btn-buy]').disabled = habis;
                modalDetail.classList.add('open');
            });
        });

        modalDetail.querySelector('[data-d-minus]')?.addEventListener('click', () => {
            qtyInp.value = Math.max(1, Number(qtyInp.value) - 1);
        });
        modalDetail.querySelector('[data-d-plus]')?.addEventListener('click', () => {
            qtyInp.value = Math.min(maxStok, Number(qtyInp.value) + 1);
        });
        modalDetail.querySelector('[data-d-btn-cart]')?.addEventListener('click', () => {
            modalDetail.querySelector('[data-d-aksi]').value = 'tambah';
        });
        modalDetail.querySelector('[data-d-btn-buy]')?.addEventListener('click', () => {
            modalDetail.querySelector('[data-d-aksi]').value = 'beli_sekarang';
        });
    }

    // Tutup modal & sidebar drawer
    const sidebarEl = document.getElementById('app-sidebar');
    const sidebarBackdrop = document.querySelector('.sidebar-backdrop');
    const menuToggle = document.querySelector('[data-toggle-sidebar]');
    const setSidebarOpen = (open) => {
        if (!sidebarEl) return;
        sidebarEl.classList.toggle('open', open);
        sidebarBackdrop?.classList.toggle('open', open);
        document.body.classList.toggle('nav-open', open);
        menuToggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    menuToggle?.addEventListener('click', () => {
        setSidebarOpen(!sidebarEl?.classList.contains('open'));
    });
    document.querySelectorAll('[data-close-sidebar]').forEach((el) => {
        el.addEventListener('click', () => setSidebarOpen(false));
    });
    sidebarEl?.querySelectorAll('.nav-item').forEach((link) => {
        link.addEventListener('click', () => setSidebarOpen(false));
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) setSidebarOpen(false);
    });

    document.querySelectorAll('.modal').forEach((m) => {
        m.addEventListener('click', (e) => { if (e.target === m) m.classList.remove('open'); });
    });
    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('.modal')?.classList.remove('open'));
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal.open').forEach((m) => m.classList.remove('open'));
            setSidebarOpen(false);
        }
    });

    // Profil: Tambah & Ubah Alamat
    const editor = document.getElementById('address-editor');
    if (editor) {
        document.querySelector('[data-address-add]')?.addEventListener('click', () => {
            editor.querySelector('[data-al-aksi]').value = 'tambah_alamat';
            editor.querySelector('[data-al-id]').value = '0';
            editor.querySelector('[data-al-label]').value = 'Rumah';
            editor.querySelector('[data-al-lengkap]').value = '';
            editor.hidden = false;
            editor.querySelector('[data-al-label]')?.focus();
        });
        document.querySelectorAll('[data-address-edit]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const a = JSON.parse(btn.dataset.addressEdit);
                editor.querySelector('[data-al-aksi]').value = 'ubah_alamat';
                editor.querySelector('[data-al-id]').value = a.id_alamat;
                editor.querySelector('[data-al-label]').value = a.label_alamat;
                editor.querySelector('[data-al-nama]').value = a.nama_penerima;
                editor.querySelector('[data-al-tel]').value = a.telepon_penerima;
                editor.querySelector('[data-al-lengkap]').value = a.alamat_lengkap;
                editor.querySelector('[data-al-utama]').checked = Number(a.is_utama) === 1;
                editor.hidden = false;
                editor.querySelector('[data-al-lengkap]')?.focus();
            });
        });
        editor.querySelector('[data-address-cancel]')?.addEventListener('click', () => {
            editor.hidden = true;
        });
    }
});
