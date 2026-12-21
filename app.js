
(() => {
  const api = 'api/index.php';
  const $ = (selector) => document.querySelector(selector);
  const $$ = (selector) => [...document.querySelectorAll(selector)];

  const request = async (route, options = {}) => {
    const opts = {
      ...options,
      headers: {
        'Content-Type': 'application/json',
        ...(options.headers || {})
      }
    };

    const response = await fetch(`${api}?route=${encodeURIComponent(route)}`, opts);
    const data = await response.json();

    if (!response.ok || data.success === false) {
      throw new Error(data.message || 'Terjadi kesalahan.');
    }

    return data;
  };

  const alert = (message, success = false) => {
    const el = $('#globalAlert') || $('#loginAlert');
    if (!el) return;
    el.textContent = message;
    el.className = `alert ${success ? 'success' : ''}`;
  };

  const rupiah = (value) =>
    new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      maximumFractionDigits: 0
    }).format(value);

  const escapeHtml = (value) =>
    String(value).replace(/[&<>"']/g, (c) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    }[c]));

  const categoryIcon = (category) => {
    const icons = {
      nasi_kotak: '<svg viewBox="0 0 24 24"><path d="M4 10h16v9H4z"/><path d="M7 10c0-4 2-6 5-6s5 2 5 6"/><path d="M8 14h8"/></svg>',
      prasmanan: '<svg viewBox="0 0 24 24"><path d="M4 14h16c0 4-3 6-8 6s-8-2-8-6Z"/><path d="M7 14c0-3 2-5 5-5s5 2 5 5"/><path d="M12 5v4"/></svg>',
      kue: '<svg viewBox="0 0 24 24"><path d="M5 10h14v10H5z"/><path d="M5 14h14M8 10c0-2 1-3 2-3s2 1 2 3M12 10c0-2 1-3 2-3s2 1 2 3"/></svg>'
    };
    return icons[category] || icons.nasi_kotak;
  };

  // LOGIN
  const loginForm = $('#loginForm');

  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      try {
        await request('login', {
          method: 'POST',
          body: JSON.stringify({
            username: $('#username').value,
            password: $('#password').value
          })
        });

        location.href = 'dashboard.php';
      } catch (err) {
        alert(err.message);
      }
    });
  }

  if (!$('#dashboard')) return;

  // NAVIGASI
  const setSection = (name) => {
    $$('.page-section').forEach((el) =>
      el.classList.toggle('active', el.id === name)
    );

    $$('.nav-link').forEach((el) =>
      el.classList.toggle('active', el.dataset.section === name)
    );

    $('.sidebar').classList.remove('open');
  };

  $$('.nav-link').forEach((link) =>
    link.addEventListener('click', (e) => {
      e.preventDefault();
      setSection(link.dataset.section);
    })
  );

  $('#menuToggle').addEventListener('click', () =>
    $('.sidebar').classList.toggle('open')
  );

  let activeMenus = [];

  // MENU
  const loadMenus = async () => {
    const result = await request('menus');
    activeMenus = result.data;

    $('#menuGrid').innerHTML = result.data.map((m) => `
      <article class="menu-card">
        <div class="menu-card-icon" aria-hidden="true">${categoryIcon(m.category)}</div>
        <div class="menu-card-body">
          <div class="menu-card-top">
            <div>
              <h3>${escapeHtml(m.name)}</h3>
              <p class="category">${m.category.replace('_', ' ')}</p>
            </div>
            <span class="price">${rupiah(m.price)}</span>
          </div>
          <span class="status">${m.is_active ? 'Aktif' : 'Nonaktif'}</span>
          <p class="allergens">Alergen: ${m.allergens.join(', ') || '-'}</p>
          <div class="menu-card-actions">
            <button class="btn btn-secondary" data-edit="${m.id}">Edit</button>
            <button class="btn ${m.is_active ? 'btn-danger' : 'btn-secondary'}"
              data-toggle="${m.id}"
              data-active="${m.is_active ? 0 : 1}">
              ${m.is_active ? 'Nonaktifkan' : 'Aktifkan'}
            </button>
          </div>
        </div>
      </article>
    `).join('');

    $('#favoriteMenus').innerHTML = result.data
      .filter(m => m.is_active)
      .slice(0, 3)
      .map(m => `
        <div class="favorite-item">
          <span class="favorite-item-icon">${m.category === 'kue' ? 'K' : m.category === 'prasmanan' ? 'P' : 'N'}</span>
          <div class="favorite-item-copy"><strong>${escapeHtml(m.name)}</strong><small>${m.category.replace('_', ' ')}</small></div>
          <span class="favorite-item-price">${rupiah(m.price)}</span>
        </div>
      `).join('') || '<p class="empty-state">Belum ada menu aktif.</p>';

    updateOrderMenuOptions();
  };

  $('#showMenuForm').addEventListener('click', () => {
    $('#menuForm').classList.remove('hidden');
    $('#menuId').value = '';
    $('#menuForm').reset();
  });

  $('#cancelMenu').addEventListener('click', () =>
    $('#menuForm').classList.add('hidden')
  );

  $('#menuForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const payload = {
      name: $('#menuName').value,
      category: $('#menuCategory').value,
      price: Number($('#menuPrice').value),
      allergens: $('#menuAllergens').value
        .split(',')
        .map(v => v.trim())
        .filter(Boolean)
    };

    try {
      if ($('#menuId').value) {
        payload.id = Number($('#menuId').value);
        payload.is_active = activeMenus.find(
          m => m.id === Number($('#menuId').value)
        ).is_active ? 1 : 0;

        await request('menus', {
          method: 'PUT',
          body: JSON.stringify(payload)
        });
      } else {
        await request('menus', {
          method: 'POST',
          body: JSON.stringify(payload)
        });
      }

      $('#menuForm').classList.add('hidden');
      await loadMenus();
      alert('Menu berhasil disimpan.', true);
    } catch (err) {
      alert(err.message);
    }
  });

  $('#menuGrid').addEventListener('click', async (e) => {
    const edit = e.target.closest('[data-edit]');
    const toggle = e.target.closest('[data-toggle]');

    if (edit) {
      const m = activeMenus.find(x => x.id === Number(edit.dataset.edit));

      $('#menuId').value = m.id;
      $('#menuName').value = m.name;
      $('#menuCategory').value = m.category;
      $('#menuPrice').value = m.price;
      $('#menuAllergens').value = m.allergens.join(',');

      $('#menuForm').classList.remove('hidden');
    }

    if (toggle) {
      const m = activeMenus.find(x => x.id === Number(toggle.dataset.toggle));

      try {
        await request('menus', {
          method: 'PUT',
          body: JSON.stringify({
            id: m.id,
            name: m.name,
            category: m.category,
            price: m.price,
            allergens: m.allergens,
            is_active: Number(toggle.dataset.active)
          })
        });

        await loadMenus();
        alert('Status menu diperbarui.', true);
      } catch (err) {
        alert(err.message);
      }
    }
  });

  // DASHBOARD
  const loadDashboard = async () => {
    const r = await request('dashboard');
    const d = r.data;

    $('#statsGrid').innerHTML = [
      ['Total Pesanan', d.orders_total],
      ['Menu Aktif', d.menus_active],
      ['Pesanan Baru', d.orders_new],
      ['Pesanan Dimasak', d.orders_cooking]
    ].map(([k, v]) => `
      <div class="stat-card">
        <span>${k}</span>
        <strong>${v}</strong>
      </div>
    `).join('');
  };

  // PESANAN
  const loadOrders = async () => {
    const r = await request('orders');

    $('#orderTable').innerHTML = r.data.map(o => `
      <tr>
        <td>
          ${escapeHtml(o.customer_name)}
          <br><small>${escapeHtml(o.phone)}</small>
        </td>
        <td>${o.event_date}</td>
        <td>${o.items.map(i =>
          `${escapeHtml(i.name)} × ${i.quantity}`
        ).join('<br>')}</td>
        <td><span class="status status-${o.status}">${o.status}</span></td>
        <td>
          <select data-status="${o.id}">
            <option value="">Ubah status</option>
            <option value="baru">Baru</option>
            <option value="dimasak">Dimasak</option>
            <option value="dikirim">Dikirim</option>
            <option value="batal">Batal</option>
          </select>
        </td>
      </tr>
    `).join('');

    $('#recentOrders').innerHTML = [...r.data]
      .sort((a, b) => String(b.created_at || '').localeCompare(String(a.created_at || '')))
      .slice(0, 4)
      .map(o => `
        <div class="activity-item">
          <div><strong>${escapeHtml(o.customer_name)}</strong><small>${o.event_date} · ${o.items.map(i => escapeHtml(i.name)).join(', ')}</small></div>
          <span class="status status-${o.status}">${o.status}</span>
        </div>
      `).join('') || '<p class="empty-state">Belum ada aktivitas pesanan.</p>';
  };

  // DAPUR
  const loadKitchen = async () => {
    const r = await request('kitchen');

    $('#kitchenList').innerHTML = r.data.map(o => `
      <article class="card">
        <div class="card-header">
          <h3>${escapeHtml(o.customer_name)}</h3>
          <span class="status status-${o.status}">${o.status}</span>
        </div>
        <div class="card-meta">
          <span>Tanggal: ${o.event_date}</span>
          <span>HP: ${escapeHtml(o.phone)}</span>
          <span>Alamat: ${escapeHtml(o.delivery_address)}</span>
        </div>
        <div class="card-menu-list">${o.items.map(i =>
          `${escapeHtml(i.name)} × ${i.quantity}`
        ).join('<br>')}</div>
      </article>
    `).join('') || '<p class="empty-state">Tidak ada pekerjaan dapur.</p>';
  };

  // PILIH MENU PESANAN
  const updateOrderMenuOptions = () => {
    $$('.order-menu').forEach(select => {
      const value = select.value;

      select.innerHTML =
        '<option value="">Pilih menu</option>' +
        activeMenus
          .filter(m => m.is_active)
          .map(m => `
            <option value="${m.id}">
              ${escapeHtml(m.name)} - ${rupiah(m.price)}
            </option>
          `).join('');

      select.value = value;
    });
  };

  const addOrderItem = () => {
    const row = document.createElement('div');
    row.className = 'order-item-row';

    row.innerHTML = `
      <select class="order-menu" required></select>
      <input class="order-qty" type="number" min="1" value="1" required>
      <button type="button" class="remove-item">×</button>
    `;

    $('#orderItems').append(row);
    updateOrderMenuOptions();
  };

  $('#showOrderForm').addEventListener('click', () => {
    $('#orderForm').classList.remove('hidden');
    $('#orderItems').innerHTML = '';
    addOrderItem();
  });

  $('#addOrderItem').addEventListener('click', addOrderItem);

  $('#orderItems').addEventListener('click', (e) => {
    if (
      e.target.classList.contains('remove-item') &&
      $$('.order-item-row').length > 1
    ) {
      e.target.closest('.order-item-row').remove();
    }
  });

  $('#orderForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const items = $$('.order-item-row').map(row => ({
      menu_id: Number(row.querySelector('.order-menu').value),
      quantity: Number(row.querySelector('.order-qty').value)
    }));

    if (items.some(i => !i.menu_id)) {
      return alert('Pilih semua menu.');
    }

    try {
      await request('orders', {
        method: 'POST',
        body: JSON.stringify({
          customer_name: $('#customerName').value,
          phone: $('#phone').value,
          event_date: $('#eventDate').value,
          delivery_address: $('#deliveryAddress').value,
          items
        })
      });

      $('#orderForm').classList.add('hidden');

      await Promise.all([
        loadOrders(),
        loadKitchen(),
        loadDashboard()
      ]);

      alert('Pesanan berhasil dibuat.', true);
    } catch (err) {
      alert(err.message);
    }
  });

  // UBAH STATUS PESANAN
  $('#orderTable').addEventListener('change', async (e) => {
    const select = e.target.closest('[data-status]');

    if (!select || !select.value) return;

    try {
      await request('orders/status', {
        method: 'PUT',
        body: JSON.stringify({
          id: Number(select.dataset.status),
          status: select.value
        })
      });

      await Promise.all([
        loadOrders(),
        loadKitchen(),
        loadDashboard()
      ]);

      alert('Status berhasil diubah.', true);
    } catch (err) {
      alert(err.message);
    }
  });

  // REKOMENDASI AI
  $('#aiForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    $('#aiResults').innerHTML = '<p>Meminta rekomendasi...</p>';

    try {
      const r = await request('ai/recommend', {
        method: 'POST',
        body: JSON.stringify({
          description: $('#eventDescription').value,
          people: Number($('#people').value),
          allergies: $('#allergies').value
            .split(',')
            .map(v => v.trim())
            .filter(Boolean)
        })
      });

      $('#aiResults').innerHTML = r.data.map(x => `
        <article class="card ai-result">
          <h3>${escapeHtml(x.name)}</h3>
          <p class="category">${escapeHtml(x.category.replace('_', ' '))}</p>
          <p>${escapeHtml(x.reason)}</p>
          <strong>${rupiah(x.price)}</strong>
          <button class="btn btn-secondary" data-ai-menu="${x.menu_id}">
            Pilih Menu Ini
          </button>
        </article>
      `).join('');
    } catch (err) {
      $('#aiResults').innerHTML = `
        <p class="alert">
          ${escapeHtml(err.message)}
          Petugas masih dapat memilih menu manual.
        </p>
      `;
    }
  });

  $('#aiResults').addEventListener('click', (e) => {
    const b = e.target.closest('[data-ai-menu]');

    if (b) {
      setSection('orders');
      $('#showOrderForm').click();

      const select = $('.order-menu');
      select.value = b.dataset.aiMenu;
    }
  });

  // RIWAYAT PEMESAN
  $('#historyForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    try {
      const phone = encodeURIComponent($('#historyPhone').value);

      const response = await fetch(
        `${api}?route=history&phone=${phone}`
      );

      const r = await response.json();

      if (!response.ok || r.success === false) {
        throw new Error(r.message || 'Terjadi kesalahan.');
      }

      $('#historyResults').innerHTML = r.data.map(o => `
        <article class="card">
          <h3>${escapeHtml(o.customer_name)}</h3>
          <p>${o.event_date} · <span class="status status-${o.status}">${o.status}</span></p>
          <p>
            ${o.items.map(i =>
              `${escapeHtml(i.name)} × ${i.quantity}`
            ).join(', ')}
          </p>
        </article>
      `).join('') || '<p class="empty-state">Tidak ada riwayat untuk nomor tersebut.</p>';

    } catch (err) {
      alert(err.message);
    }
  });

  // MEMUAT DATA AWAL
  Promise.all([
    loadMenus(),
    loadDashboard(),
    loadOrders(),
    loadKitchen()
  ]).catch(err => alert(err.message));

})();
