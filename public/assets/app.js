(function(){
  const apiUrl = 'api.php';
  const initial = window.__INITIAL__ || {};

  const categoriesList = document.getElementById('categories-list');
  const productsList = document.getElementById('products-list');
  const sortSelect = document.getElementById('sort-select');

  let state = {
    category: initial.selectedCategory || null,
    sort: initial.selectedSort || 'new'
  };

  sortSelect.value = state.sort;

  function renderCategories(categories) {
    categoriesList.innerHTML = '';
    const allItem = document.createElement('li');
    allItem.className = 'list-group-item d-flex justify-content-between align-items-center';
    allItem.innerHTML = `<span data-id="">Усі</span><span class="badge bg-secondary rounded-pill">${categories.reduce((s,c)=>s+Number(c.products_count),0)}</span>`;
    allItem.addEventListener('click', ()=>selectCategory(null));
    categoriesList.appendChild(allItem);

    categories.forEach(cat => {
      const li = document.createElement('li');
      li.className = 'list-group-item d-flex justify-content-between align-items-center';
      li.innerHTML = `<span data-id="${cat.id}">${escapeHtml(cat.name)}</span><span class="badge bg-secondary rounded-pill">${cat.products_count}</span>`;
      li.addEventListener('click', ()=>selectCategory(Number(cat.id)));
      categoriesList.appendChild(li);
    });

    highlightSelectedCategory();
  }

  function renderProducts(products) {
    productsList.innerHTML = '';
    if (!products.length) {
      productsList.innerHTML = '<div class="col-12">Товари не знайдені.</div>';
      return;
    }
    products.forEach(p => {
      const col = document.createElement('div');
      col.className = 'col-md-4';
      col.innerHTML = `
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <h6 class="card-title">${escapeHtml(p.name)}</h6>
            <p class="card-text">Ціна: ${Number(p.price).toFixed(2)} грн</p>
            <p class="card-text mt-auto small text-muted">${escapeHtml(p.created_at)}</p>
            <button class="btn btn-primary mt-2 buy-btn" data-id="${p.id}">Купити</button>
          </div>
        </div>
      `;
      productsList.appendChild(col);
    });

    document.querySelectorAll('.buy-btn').forEach(btn => {
      btn.addEventListener('click', ()=>openProductModal(btn.dataset.id));
    });
  }

  function fetchProducts() {
    const params = new URLSearchParams();
    params.set('action','products');
    if (state.category) params.set('category', state.category);
    params.set('sort', state.sort);

    const url = new URL(window.location);
    url.searchParams.set('sort', state.sort);
    if (state.category) url.searchParams.set('category', state.category); else url.searchParams.delete('category');
    history.pushState({}, '', url);

    fetch(apiUrl + '?' + params.toString())
      .then(r=>r.json())
      .then(data => renderProducts(data.products || []))
      .catch(err => console.error(err));
  }

  function selectCategory(catId) {
    state.category = catId || null;
    highlightSelectedCategory();
    fetchProducts();
  }

  function highlightSelectedCategory() {
    Array.from(categoriesList.querySelectorAll('li')).forEach(li => li.classList.remove('active'));
    Array.from(categoriesList.querySelectorAll('li')).forEach(li => {
      const span = li.querySelector('span[data-id]');
      if (!span) return;
      const id = span.getAttribute('data-id');
      if ((id === '' && state.category === null) || (id !== '' && Number(id) === state.category)) {
        li.classList.add('active');
      }
    });
  }

  sortSelect.addEventListener('change', ()=>{
    state.sort = sortSelect.value;
    fetchProducts();
  });

  function openProductModal(id) {
    fetch(apiUrl + '?action=product&id=' + encodeURIComponent(id))
      .then(r=>r.json())
      .then(data => {
        if (data.product) {
          const p = data.product;
          const body = document.getElementById('product-modal-body');
          body.innerHTML = `<h5>${escapeHtml(p.name)}</h5><p>Ціна: ${Number(p.price).toFixed(2)} грн</p><p>Дата: ${escapeHtml(p.created_at)}</p>`;
          const modal = new bootstrap.Modal(document.getElementById('productModal'));
          modal.show();
        }
      });
  }

  function escapeHtml(str){
    if (str === null || str === undefined) return '';
    return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#39;'}[m]));
  }

  renderCategories(initial.categories || []);
  renderProducts(initial.products || []);

})();
