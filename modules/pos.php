<div id="pos" class="tab-content active">
    <div class="pos-layout">
        <div class="pos-products">
            <div class="search-bar">
                <div class="input-group" style="flex: 1;">
                    <input type="text" class="form-control" id="item-search" placeholder="Search products by name, code, or category...">
                    <button class="btn btn-primary" id="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <button class="btn btn-success" id="quick-sale-btn">
                    <i class="fas fa-bolt"></i> Quick Sale
                </button>
            </div>
            <div class="product-grid" id="pos-products"></div>
        </div>
        
        <div class="cart-panel">
            <div class="cart-header">
                <h3><i class="fas fa-shopping-cart"></i> Shopping Cart</h3>
                <input type="date" id="bill-date" class="form-control" style="width: auto; background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: white;">
            </div>
            
            <div class="cart-customer">
                <label>Bill To:</label>
                <input type="text" class="form-control" id="customer-name" placeholder="Customer name" list="client-list" style="flex: 1;">
                <datalist id="client-list"></datalist>
            </div>
            
            <div class="cart-items" id="cart-items">
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Cart is empty</p>
                </div>
            </div>
            
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">QAR 0.00</span>
                </div>
                <div class="summary-row discount-row">
                    <span>Discount</span>
                    <div class="d-flex gap-2 align-center">
                        <select id="discount-type" class="form-control" style="width: auto; padding: 0.375rem 0.5rem;">
                            <option value="percentage">%</option>
                            <option value="fixed">Fixed</option>
                        </select>
                        <input type="number" id="discount-amount" class="form-control" min="0" step="0.01" placeholder="0" style="width: 80px;">
                    </div>
                    <span id="discount-value">- QAR 0.00</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="total-amount">QAR 0.00</span>
                </div>
                <div class="form-group mb-0" style="margin-top: 1rem;">
                    <select id="payment-method" class="form-control">
                        <option value="cash">Cash Payment</option>
                        <option value="card">Card Payment</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="credit">Credit</option>
                    </select>
                </div>
            </div>
            
            <div class="cart-actions">
                <button class="btn btn-danger" id="clear-cart-btn">
                    <i class="fas fa-trash"></i> Clear
                </button>
                <button class="btn btn-primary" id="checkout-btn">
                    <i class="fas fa-check-circle"></i> Checkout
                </button>
            </div>
        </div>
    </div>
</div>
