const App = {
    products: [],
    clients: [],
    categories: [],
    settings: {},
    cart: [],
    currentTab: 'pos',

    async init() {
        this.updateDateTime();
        setInterval(() => this.updateDateTime(), 1000);
        
        await Promise.all([
            this.loadProducts(),
            this.loadClients(),
            this.loadCategories(),
            this.loadSettings()
        ]);
        
        this.setupEventListeners();
        this.initBillDate();
        this.showTab('pos');
    },

    updateDateTime() {
        const now = new Date();
        const options = { 
            weekday: 'short', 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit'
        };
        const el = document.getElementById('datetime');
        if (el) el.textContent = now.toLocaleDateString('en-US', options);
    },

    initBillDate() {
        const billDate = document.getElementById('bill-date');
        if (billDate) billDate.value = new Date().toISOString().split('T')[0];
    },

    async apiCall(url, options = {}) {
        try {
            const response = await fetch(url, {
                headers: { 'Content-Type': 'application/json' },
                ...options
            });
            return await response.json();
        } catch (error) {
            console.error('API Error:', error);
            this.showToast('Connection error. Please try again.', 'error');
            return { success: false, error: error.message };
        }
    },

    async loadProducts() {
        const result = await this.apiCall('api/products.php?action=list');
        if (result.success) {
            this.products = result.data || [];
            this.renderPOSProducts();
            this.renderInventoryTable();
        }
    },

    async loadClients() {
        const result = await this.apiCall('api/clients.php?action=list');
        if (result.success) {
            this.clients = result.data || [];
            this.updateClientDatalist();
            this.renderClientsTable();
        }
    },

    async loadCategories() {
        const result = await this.apiCall('api/settings.php?action=categories');
        if (result.success) {
            this.categories = result.data || [];
            this.updateCategorySelects();
        }
    },

    async loadSettings() {
        const result = await this.apiCall('api/settings.php?action=get');
        if (result.success) {
            this.settings = result.data || {};
        }
    },

    setupEventListeners() {
        document.getElementById('menu-toggle')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('sidebar-overlay').classList.toggle('active');
        });

        document.getElementById('sidebar-overlay')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.remove('active');
            document.getElementById('sidebar-overlay').classList.remove('active');
        });

        document.querySelectorAll('.nav-item').forEach(btn => {
            btn.addEventListener('click', () => {
                const tab = btn.dataset.tab;
                this.showTab(tab);
                document.getElementById('sidebar').classList.remove('active');
                document.getElementById('sidebar-overlay').classList.remove('active');
            });
        });

        document.getElementById('item-search')?.addEventListener('input', (e) => {
            this.renderPOSProducts(e.target.value);
        });

        document.getElementById('clear-cart-btn')?.addEventListener('click', () => this.clearCart());
        document.getElementById('checkout-btn')?.addEventListener('click', () => this.checkout());
        document.getElementById('discount-amount')?.addEventListener('input', () => this.updateCartTotals());
        document.getElementById('discount-type')?.addEventListener('change', () => this.updateCartTotals());

        document.getElementById('add-item-btn')?.addEventListener('click', () => this.openProductModal());
        document.getElementById('add-client-btn')?.addEventListener('click', () => this.openClientModal());
        document.getElementById('add-quotation-btn')?.addEventListener('click', () => this.openQuotationModal());
        document.getElementById('add-delivery-btn')?.addEventListener('click', () => this.openDeliveryModal());

        document.getElementById('quick-sale-btn')?.addEventListener('click', () => this.openQuickSaleModal());

        document.getElementById('inventory-search')?.addEventListener('input', (e) => {
            this.filterInventory();
        });
        document.getElementById('category-filter')?.addEventListener('change', () => this.filterInventory());
        document.getElementById('status-filter')?.addEventListener('change', () => this.filterInventory());

        document.getElementById('generate-report-btn')?.addEventListener('click', () => this.generateReport());

        window.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-overlay')) {
                e.target.classList.remove('active');
            }
        });
    },

    showTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        document.querySelectorAll('.nav-item').forEach(btn => {
            btn.classList.remove('active');
        });

        document.getElementById(tabId)?.classList.add('active');
        document.querySelector(`[data-tab="${tabId}"]`)?.classList.add('active');
        
        this.currentTab = tabId;

        if (tabId === 'quotation') this.loadQuotations();
        if (tabId === 'delivery') this.loadDeliveries();
        if (tabId === 'reports') this.initReportDates();
    },

    renderPOSProducts(search = '') {
        const container = document.getElementById('pos-products');
        if (!container) return;

        let filtered = this.products;
        if (search) {
            const term = search.toLowerCase();
            filtered = this.products.filter(p => 
                p.name?.toLowerCase().includes(term) || 
                p.code?.toLowerCase().includes(term) ||
                p.category_name?.toLowerCase().includes(term)
            );
        }

        if (filtered.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <p>No products found</p>
                </div>
            `;
            return;
        }

        container.innerHTML = filtered.map(product => {
            const stockClass = product.stock <= 0 ? 'out-of-stock' : 
                              product.stock <= product.min_stock ? 'low-stock' : 'in-stock';
            const stockText = product.stock <= 0 ? 'Out of stock' : `${product.stock} in stock`;
            
            return `
                <div class="product-card" onclick="App.addToCart(${product.id})">
                    <div class="product-name">${this.escapeHtml(product.name)}</div>
                    <div class="product-code">${this.escapeHtml(product.code)}</div>
                    <div class="product-price">QAR ${parseFloat(product.selling_price).toFixed(2)}</div>
                    <div class="product-stock">
                        <span class="stock-indicator ${stockClass}"></span>
                        ${stockText}
                    </div>
                </div>
            `;
        }).join('');
    },

    addToCart(productId) {
        const product = this.products.find(p => p.id == productId);
        if (!product) return;

        if (product.stock <= 0) {
            this.showToast('Product is out of stock', 'warning');
            return;
        }

        const existing = this.cart.find(item => item.product_id == productId);
        if (existing) {
            if (existing.quantity >= product.stock) {
                this.showToast('Not enough stock available', 'warning');
                return;
            }
            existing.quantity++;
            existing.total = existing.quantity * existing.price;
        } else {
            this.cart.push({
                product_id: product.id,
                code: product.code,
                name: product.name,
                unit: product.unit || 'PCS',
                price: parseFloat(product.selling_price),
                quantity: 1,
                total: parseFloat(product.selling_price)
            });
        }

        this.renderCart();
        this.playBeep();
    },

    updateCartQuantity(index, delta) {
        const item = this.cart[index];
        if (!item) return;

        const product = this.products.find(p => p.id == item.product_id);
        const newQty = item.quantity + delta;

        if (newQty <= 0) {
            this.removeFromCart(index);
            return;
        }

        if (product && newQty > product.stock) {
            this.showToast('Not enough stock available', 'warning');
            return;
        }

        item.quantity = newQty;
        item.total = item.quantity * item.price;
        this.renderCart();
    },

    removeFromCart(index) {
        this.cart.splice(index, 1);
        this.renderCart();
    },

    clearCart() {
        this.cart = [];
        this.renderCart();
        document.getElementById('customer-name').value = '';
        document.getElementById('discount-amount').value = '';
        document.getElementById('discount-type').value = 'percentage';
    },

    renderCart() {
        const container = document.getElementById('cart-items');
        if (!container) return;

        if (this.cart.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Cart is empty</p>
                </div>
            `;
        } else {
            container.innerHTML = this.cart.map((item, index) => `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${this.escapeHtml(item.name)}</div>
                        <div class="cart-item-price">QAR ${item.price.toFixed(2)} × ${item.quantity}</div>
                    </div>
                    <div class="cart-item-quantity">
                        <button class="qty-btn" onclick="App.updateCartQuantity(${index}, -1)">-</button>
                        <span>${item.quantity}</span>
                        <button class="qty-btn" onclick="App.updateCartQuantity(${index}, 1)">+</button>
                    </div>
                    <div class="cart-item-total">QAR ${item.total.toFixed(2)}</div>
                    <div class="cart-item-remove" onclick="App.removeFromCart(${index})">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
            `).join('');
        }

        this.updateCartTotals();
    },

    updateCartTotals() {
        const subtotal = this.cart.reduce((sum, item) => sum + item.total, 0);
        const discountType = document.getElementById('discount-type')?.value || 'percentage';
        const discountAmount = parseFloat(document.getElementById('discount-amount')?.value) || 0;
        
        let discountValue = 0;
        if (discountType === 'percentage') {
            discountValue = subtotal * (discountAmount / 100);
        } else {
            discountValue = discountAmount;
        }
        
        const total = Math.max(0, subtotal - discountValue);

        document.getElementById('subtotal').textContent = `QAR ${subtotal.toFixed(2)}`;
        document.getElementById('discount-value').textContent = `- QAR ${discountValue.toFixed(2)}`;
        document.getElementById('total-amount').textContent = `QAR ${total.toFixed(2)}`;
    },

    async checkout() {
        if (this.cart.length === 0) {
            this.showToast('Cart is empty', 'warning');
            return;
        }

        const subtotal = this.cart.reduce((sum, item) => sum + item.total, 0);
        const discountType = document.getElementById('discount-type')?.value || 'percentage';
        const discountAmount = parseFloat(document.getElementById('discount-amount')?.value) || 0;
        const discountValue = discountType === 'percentage' ? subtotal * (discountAmount / 100) : discountAmount;
        const total = Math.max(0, subtotal - discountValue);

        const clientName = document.getElementById('customer-name')?.value || 'Walk-in Customer';
        const client = this.clients.find(c => c.name === clientName);

        const saleData = {
            client_id: client?.id || null,
            client_name: clientName,
            cashier_name: document.getElementById('user-name')?.textContent || 'Admin',
            subtotal: subtotal,
            discount_type: discountType,
            discount_amount: discountAmount,
            discount_value: discountValue,
            total: total,
            payment_method: document.getElementById('payment-method')?.value || 'cash',
            sale_date: document.getElementById('bill-date')?.value || new Date().toISOString().split('T')[0],
            items: this.cart
        };

        const result = await this.apiCall('api/sales.php?action=create', {
            method: 'POST',
            body: JSON.stringify(saleData)
        });

        if (result.success) {
            this.showToast('Sale completed successfully!', 'success');
            this.printInvoice(result.data.id);
            this.clearCart();
            this.loadProducts();
        } else {
            this.showToast(result.error || 'Failed to process sale', 'error');
        }
    },

    async printInvoice(saleId) {
        window.open(`prints/invoice.php?id=${saleId}`, '_blank', 'width=400,height=600');
    },

    renderInventoryTable() {
        const tbody = document.getElementById('inventory-tbody');
        if (!tbody) return;

        if (this.products.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center">No products found</td></tr>';
            return;
        }

        tbody.innerHTML = this.products.map(product => {
            const stockClass = product.stock <= 0 ? 'danger' : 
                              product.stock <= product.min_stock ? 'warning' : 'success';
            return `
                <tr>
                    <td class="font-mono">${this.escapeHtml(product.code)}</td>
                    <td>${this.escapeHtml(product.name)}</td>
                    <td>${product.unit || 'PCS'}</td>
                    <td>${product.category_name || '-'}</td>
                    <td class="text-right">QAR ${parseFloat(product.cost_price || 0).toFixed(2)}</td>
                    <td class="text-right">QAR ${parseFloat(product.selling_price).toFixed(2)}</td>
                    <td class="text-center"><span class="badge badge-${stockClass}">${product.stock}</span></td>
                    <td>
                        <button class="btn btn-sm btn-secondary" onclick="App.editProduct(${product.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="App.deleteProduct(${product.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    },

    async filterInventory() {
        const search = document.getElementById('inventory-search')?.value || '';
        const category = document.getElementById('category-filter')?.value || '';
        const status = document.getElementById('status-filter')?.value || '';

        const result = await this.apiCall(`api/products.php?action=list&search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}&status=${status}`);
        if (result.success) {
            this.products = result.data || [];
            this.renderInventoryTable();
        }
    },

    renderClientsTable() {
        const tbody = document.getElementById('clients-tbody');
        if (!tbody) return;

        if (this.clients.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No clients found</td></tr>';
            return;
        }

        tbody.innerHTML = this.clients.map(client => `
            <tr>
                <td class="font-mono">#${client.id}</td>
                <td>${this.escapeHtml(client.name)}</td>
                <td>
                    ${client.phone ? `<div>${client.phone}</div>` : ''}
                    ${client.email ? `<div class="text-muted">${client.email}</div>` : ''}
                </td>
                <td><span class="badge badge-secondary">${client.client_type || 'retail'}</span></td>
                <td class="text-right ${client.balance > 0 ? 'text-danger' : ''}">
                    QAR ${parseFloat(client.balance || 0).toFixed(2)}
                </td>
                <td>
                    <button class="btn btn-sm btn-secondary" onclick="App.editClient(${client.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="App.deleteClient(${client.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    },

    updateClientDatalist() {
        const datalist = document.getElementById('client-list');
        if (!datalist) return;
        datalist.innerHTML = this.clients.map(c => `<option value="${this.escapeHtml(c.name)}">`).join('');
    },

    updateCategorySelects() {
        const selects = document.querySelectorAll('#category-filter, #item-category');
        selects.forEach(select => {
            if (!select) return;
            const currentValue = select.value;
            const isFilter = select.id === 'category-filter';
            
            select.innerHTML = isFilter ? '<option value="">All Categories</option>' : '';
            this.categories.forEach(cat => {
                select.innerHTML += `<option value="${this.escapeHtml(cat.name)}">${this.escapeHtml(cat.name)}</option>`;
            });
            
            select.value = currentValue;
        });
    },

    async loadQuotations() {
        const result = await this.apiCall('api/quotations.php?action=list');
        if (result.success) {
            this.renderQuotationsTable(result.data || []);
        }
    },

    renderQuotationsTable(quotations) {
        const tbody = document.getElementById('quotation-tbody');
        if (!tbody) return;

        if (quotations.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No quotations found</td></tr>';
            return;
        }

        tbody.innerHTML = quotations.map(q => `
            <tr>
                <td class="font-mono">${q.quotation_number}</td>
                <td>${new Date(q.created_at).toLocaleDateString()}</td>
                <td>${this.escapeHtml(q.client_name || 'N/A')}</td>
                <td class="text-right">QAR ${parseFloat(q.total).toFixed(2)}</td>
                <td><span class="badge badge-${this.getStatusClass(q.status)}">${q.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-secondary" onclick="App.viewQuotation(${q.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-success" onclick="App.printQuotation(${q.id})">
                        <i class="fas fa-print"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    },

    async loadDeliveries() {
        const result = await this.apiCall('api/deliveries.php?action=list');
        if (result.success) {
            this.renderDeliveriesTable(result.data || []);
        }
    },

    renderDeliveriesTable(deliveries) {
        const tbody = document.getElementById('delivery-tbody');
        if (!tbody) return;

        if (deliveries.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No delivery notes found</td></tr>';
            return;
        }

        tbody.innerHTML = deliveries.map(d => `
            <tr>
                <td class="font-mono">${d.delivery_number}</td>
                <td>${new Date(d.delivery_date).toLocaleDateString()}</td>
                <td>${this.escapeHtml(d.client_name || 'N/A')}</td>
                <td>${d.item_count} items</td>
                <td><span class="badge badge-${this.getStatusClass(d.status)}">${d.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-secondary" onclick="App.viewDelivery(${d.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-success" onclick="App.printDeliveryNote(${d.id})">
                        <i class="fas fa-print"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    },

    getStatusClass(status) {
        const classes = {
            pending: 'warning',
            approved: 'success',
            rejected: 'danger',
            delivered: 'success',
            cancelled: 'danger',
            converted: 'info'
        };
        return classes[status] || 'secondary';
    },

    initReportDates() {
        const endDate = document.getElementById('date-range-end');
        const startDate = document.getElementById('date-range-start');
        if (endDate && !endDate.value) {
            endDate.value = new Date().toISOString().split('T')[0];
        }
        if (startDate && !startDate.value) {
            const thirtyDaysAgo = new Date();
            thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
            startDate.value = thirtyDaysAgo.toISOString().split('T')[0];
        }
    },

    async generateReport() {
        const startDate = document.getElementById('date-range-start')?.value;
        const endDate = document.getElementById('date-range-end')?.value;

        if (!startDate || !endDate) {
            this.showToast('Please select date range', 'warning');
            return;
        }

        const result = await this.apiCall(`api/sales.php?action=report&start_date=${startDate}&end_date=${endDate}`);
        if (result.success) {
            this.renderReport(result.data);
        }
    },

    renderReport(data) {
        const container = document.getElementById('report-container');
        if (!container) return;

        const summary = data.summary || {};
        container.innerHTML = `
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title">Sales Summary</h4>
                </div>
                <div class="card-body">
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="label">Total Transactions</span>
                            <span class="value">${summary.total_transactions || 0}</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Total Sales</span>
                            <span class="value">QAR ${parseFloat(summary.total_sales || 0).toFixed(2)}</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Average Sale</span>
                            <span class="value">QAR ${parseFloat(summary.average_sale || 0).toFixed(2)}</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Total Discounts</span>
                            <span class="value">QAR ${parseFloat(summary.total_discounts || 0).toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Top Products</h4>
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-right">Quantity</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${(data.top_products || []).map(p => `
                                <tr>
                                    <td>${this.escapeHtml(p.product_name)}</td>
                                    <td class="text-right">${p.total_qty}</td>
                                    <td class="text-right">QAR ${parseFloat(p.total_amount).toFixed(2)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    },

    printQuotation(id) {
        window.open(`prints/quotation.php?id=${id}`, '_blank', 'width=800,height=600');
    },

    printDeliveryNote(id) {
        window.open(`prints/delivery-note.php?id=${id}`, '_blank', 'width=800,height=600');
    },

    openProductModal(product = null) {
        this.openModal('item-modal', product);
    },

    openClientModal(client = null) {
        this.openModal('client-modal', client);
    },

    openQuotationModal() {
        this.openModal('quotation-modal');
    },

    openDeliveryModal() {
        this.openModal('delivery-modal');
    },

    openQuickSaleModal() {
        document.getElementById('quick-item-name').value = '';
        document.getElementById('quick-item-qty').value = '1';
        document.getElementById('quick-item-price').value = '';
        this.openModal('quick-sale-modal');
    },

    addQuickSaleItem() {
        const name = document.getElementById('quick-item-name')?.value?.trim();
        const quantity = parseInt(document.getElementById('quick-item-qty')?.value) || 1;
        const price = parseFloat(document.getElementById('quick-item-price')?.value) || 0;

        if (!name) {
            this.showToast('Please enter item description', 'warning');
            return;
        }

        if (price <= 0) {
            this.showToast('Please enter a valid price', 'warning');
            return;
        }

        this.cart.push({
            product_id: null,
            code: 'QUICK',
            name: name,
            unit: 'PCS',
            price: price,
            quantity: quantity,
            total: price * quantity,
            is_quick_sale: true
        });

        this.renderCart();
        this.closeModal('quick-sale-modal');
        this.showToast('Item added to cart', 'success');
        this.playBeep();
    },

    openModal(modalId, data = null) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            if (data) {
                this.populateModalForm(modalId, data);
            }
        }
    },

    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
            const form = modal.querySelector('form');
            if (form) form.reset();
        }
    },

    populateModalForm(modalId, data) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        Object.keys(data).forEach(key => {
            const input = modal.querySelector(`[name="${key}"]`);
            if (input) input.value = data[key];
        });
    },

    async editProduct(id) {
        const result = await this.apiCall(`api/products.php?action=get&id=${id}`);
        if (result.success && result.data) {
            this.openProductModal(result.data);
        }
    },

    async deleteProduct(id) {
        if (!confirm('Are you sure you want to delete this product?')) return;
        
        const result = await this.apiCall(`api/products.php?action=delete&id=${id}`);
        if (result.success) {
            this.showToast('Product deleted successfully', 'success');
            this.loadProducts();
        } else {
            this.showToast(result.error || 'Failed to delete product', 'error');
        }
    },

    async editClient(id) {
        const result = await this.apiCall(`api/clients.php?action=get&id=${id}`);
        if (result.success && result.data) {
            this.openClientModal(result.data);
        }
    },

    async deleteClient(id) {
        if (!confirm('Are you sure you want to delete this client?')) return;
        
        const result = await this.apiCall(`api/clients.php?action=delete&id=${id}`);
        if (result.success) {
            this.showToast('Client deleted successfully', 'success');
            this.loadClients();
        } else {
            this.showToast(result.error || 'Failed to delete client', 'error');
        }
    },

    showToast(message, type = 'info') {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icon = type === 'success' ? 'check-circle' : 
                     type === 'error' ? 'times-circle' : 
                     type === 'warning' ? 'exclamation-triangle' : 'info-circle';
        
        toast.innerHTML = `<i class="fas fa-${icon}"></i><span>${message}</span>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    },

    playBeep() {
        try {
            const audio = new Audio('assets/sounds/beep.mp3');
            audio.volume = 0.3;
            audio.play().catch(() => {});
        } catch (e) {}
    },

    escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },

    async logout() {
        const result = await this.apiCall('api/auth.php?action=logout');
        window.location.reload();
    }
};

document.addEventListener('DOMContentLoaded', () => App.init());

window.App = App;
