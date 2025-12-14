<div id="inventory" class="tab-content">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-boxes-stacked"></i> Inventory Management</h4>
        </div>
        <div class="card-body">
            <div class="controls-bar">
                <div class="search-input" style="flex: 1; position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" class="form-control" id="inventory-search" placeholder="Search products..." style="padding-left: 2.5rem;">
                </div>
                <div class="filter-group">
                    <select class="form-control" id="category-filter">
                        <option value="">All Categories</option>
                    </select>
                    <select class="form-control" id="status-filter">
                        <option value="">All Status</option>
                        <option value="in-stock">In Stock</option>
                        <option value="low-stock">Low Stock</option>
                        <option value="out-of-stock">Out of Stock</option>
                    </select>
                </div>
                <button class="btn btn-primary" id="add-item-btn">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Unit</th>
                            <th>Category</th>
                            <th>Cost Price</th>
                            <th>Selling Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-tbody">
                        <tr>
                            <td colspan="8" class="text-center text-muted">Loading products...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
