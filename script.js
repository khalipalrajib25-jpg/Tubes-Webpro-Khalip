document.addEventListener('DOMContentLoaded', function() {
    const FAV_KEY = 'resepKitaFavorit';

    function getFavorit() {
        try {
            return JSON.parse(localStorage.getItem(FAV_KEY)) || [];
        } catch (e) {
            return [];
        }
    }

    function saveFavorit(list) {
        localStorage.setItem(FAV_KEY, JSON.stringify(list));
    }

    function syncFavUI() {
        const favList = getFavorit();

        document.querySelectorAll('.btn-fav').forEach(btn => {
            const slug = btn.getAttribute('data-slug');
            const aktif = favList.includes(slug);
            btn.classList.toggle('is-fav', aktif);
            btn.textContent = aktif ? '❤️' : '🤍';
        });

        document.querySelectorAll('.btn-fav-detail').forEach(btn => {
            const slug = btn.getAttribute('data-slug');
            const aktif = favList.includes(slug);
            btn.classList.toggle('is-fav', aktif);
            const icon = btn.querySelector('.fav-icon');
            const text = btn.querySelector('.fav-text');
            if (icon) icon.textContent = aktif ? '❤️' : '🤍';
            if (text) text.textContent = aktif ? 'Tersimpan' : 'Favorit';
        });
    }

    function toggleFavorit(slug) {
        let favList = getFavorit();
        if (favList.includes(slug)) {
            favList = favList.filter(item => item !== slug);
        } else {
            favList.push(slug);
        }
        saveFavorit(favList);
        syncFavUI();
        if (activeCategory === 'favorit') filterResep();
    }

    document.querySelectorAll('.btn-fav, .btn-fav-detail').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            toggleFavorit(this.getAttribute('data-slug'));
        });
    });

    // === FILTER KATEGORI, FAVORIT & PENCARIAN ===
    const searchInput = document.querySelector('.search-input');
    const catButtons = document.querySelectorAll('.cat-btn');
    const cardWraps = document.querySelectorAll('.menu-grid .card-wrap[data-kategori]');
    const pesanKosong = document.getElementById('pesanKosong');
    let activeCategory = 'semua';

    function filterResep() {
        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const favList = getFavorit();
        let jumlahTampil = 0;

        cardWraps.forEach(wrap => {
            const title = wrap.querySelector('.card-footer span').innerText.toLowerCase();
            const kategori = wrap.getAttribute('data-kategori');
            const slug = wrap.getAttribute('data-slug');

            const cocokNama = title.includes(keyword);
            const cocokKategori =
                (activeCategory === 'semua') ||
                (activeCategory === 'favorit' && favList.includes(slug)) ||
                (kategori === activeCategory);

            if (cocokNama && cocokKategori) {
                wrap.style.display = 'block';
                jumlahTampil++;
            } else {
                wrap.style.display = 'none';
            }
        });

        if (pesanKosong) {
            if (activeCategory === 'favorit' && favList.length === 0) {
                pesanKosong.textContent = 'Belum ada resep favorit. Klik ikon hati pada menu yang kamu suka!';
            } else {
                pesanKosong.textContent = 'Yah, resep yang kamu cari tidak ditemukan. Coba kata kunci lain!';
            }
            pesanKosong.style.display = (jumlahTampil === 0) ? 'block' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterResep);
    }

    catButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            catButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.getAttribute('data-filter');
            filterResep();
        });
    });

    // Baca filter dari URL (?kategori=...)
    const urlParams = new URLSearchParams(window.location.search);
    const kategoriParam = urlParams.get('kategori');
    if (kategoriParam && catButtons.length > 0) {
        const targetBtn = document.querySelector(`.cat-btn[data-filter="${kategoriParam}"]`);
        if (targetBtn) {
            catButtons.forEach(b => b.classList.remove('active'));
            targetBtn.classList.add('active');
            activeCategory = kategoriParam;
        }
    }

    syncFavUI();
    if (cardWraps.length > 0) filterResep();

    // === CHECKLIST INTERAKTIF BAHAN & LANGKAH ===
    document.querySelectorAll('.check-item').forEach(cb => {
        cb.addEventListener('change', function() {
            const li = this.closest('li');
            if (li) li.classList.toggle('checked', this.checked);
        });
    });
});