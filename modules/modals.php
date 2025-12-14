<div id="item-modal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Add / Edit Product</h3>
            <button class="modal-close" onclick="App.closeModal('item-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="item-form">
                <input type="hidden" name="id" id="item-id">
                <div class="form-group">
                    <label class="form-label">Product Code</label>
                    <input type="text" class="form-control" name="code" id="item-code" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="name" id="item-name" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Unit</label>
                        <select class="form-control" name="unit" id="item-unit">
                            <option value="PCS">PCS</option>
                            <option value="BOX">BOX</option>
                            <option value="KG">KG</option>
                            <option value="LTR">LTR</option>
                            <option value="MTR">MTR</option>
                            <option value="SET">SET</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select class="form-control" name="category" id="item-category"></select>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Cost Price</label>
                        <input type="number" class="form-control" name="cost_price" id="item-cost" min="0" step="0.01">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selling Price</label>
                        <input type="number" class="form-control" name="selling_price" id="item-price" min="0" step="0.01" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" class="form-control" name="stock" id="item-stock" min="0" value="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Minimum Stock</label>
                        <input type="number" class="form-control" name="min_stock" id="item-min-stock" min="0" value="5">
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="App.closeModal('item-modal')">Cancel</button>
            <button class="btn btn-primary" onclick="App.saveProduct()">Save Product</button>
        </div>
    </div>
</div>

<div id="client-modal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Add / Edit Client</h3>
            <button class="modal-close" onclick="App.closeModal('client-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="client-form">
                <input type="hidden" name="id" id="client-id">
                <div class="form-group">
                    <label class="form-label">Client Name</label>
                    <input type="text" class="form-control" name="name" id="client-name" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="client-email">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="client-phone">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="address" id="client-address" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Client Type</label>
                    <select class="form-control" name="client_type" id="client-type">
                        <option value="retail">Retail</option>
                        <option value="wholesale">Wholesale</option>
                        <option value="corporate">Corporate</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="App.closeModal('client-modal')">Cancel</button>
            <button class="btn btn-primary" onclick="App.saveClient()">Save Client</button>
        </div>
    </div>
</div>

<div id="quick-sale-modal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Quick Sale</h3>
            <button class="modal-close" onclick="App.closeModal('quick-sale-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="quick-sale-form">
                <div class="form-group">
                    <label class="form-label">Item Description</label>
                    <input type="text" class="form-control" name="name" id="quick-item-name" placeholder="Enter item name" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" id="quick-item-qty" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" id="quick-item-price" min="0" step="0.01" required>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="App.closeModal('quick-sale-modal')">Cancel</button>
            <button class="btn btn-primary" onclick="App.addQuickSaleItem()">Add to Cart</button>
        </div>
    </div>
</div>

<div id="quotation-modal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3 class="modal-title">New Quotation</h3>
            <button class="modal-close" onclick="App.closeModal('quotation-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="quotation-form">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Client</label>
                        <select class="form-control" name="client_id" id="quotation-client">
                            <option value="">Select Client</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Valid Until</label>
                        <input type="date" class="form-control" name="valid_until" id="quotation-valid-until">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" id="quotation-notes" rows="2"></textarea>
                </div>
                <p class="text-muted text-center">Items from current cart will be used for this quotation</p>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="App.closeModal('quotation-modal')">Cancel</button>
            <button class="btn btn-primary" onclick="App.createQuotation()">Create Quotation</button>
        </div>
    </div>
</div>

<div id="delivery-modal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3 class="modal-title">New Delivery Note</h3>
            <button class="modal-close" onclick="App.closeModal('delivery-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="delivery-form">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Client</label>
                        <select class="form-control" name="client_id" id="delivery-client">
                            <option value="">Select Client</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Delivery Date</label>
                        <input type="date" class="form-control" name="delivery_date" id="delivery-date">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Delivery Address</label>
                    <textarea class="form-control" name="delivery_address" id="delivery-address" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" id="delivery-notes" rows="2"></textarea>
                </div>
                <p class="text-muted text-center">Items from current cart will be used for this delivery note</p>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="App.closeModal('delivery-modal')">Cancel</button>
            <button class="btn btn-primary" onclick="App.createDelivery()">Create Delivery Note</button>
        </div>
    </div>
</div>
