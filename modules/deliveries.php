<div id="delivery" class="tab-content">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-truck"></i> Delivery Notes</h4>
        </div>
        <div class="card-body">
            <div class="controls-bar">
                <div class="search-input" style="flex: 1; position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" class="form-control" id="delivery-search" placeholder="Search delivery notes..." style="padding-left: 2.5rem;">
                </div>
                <div class="filter-group">
                    <select class="form-control" id="delivery-status-filter">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <button class="btn btn-primary" id="add-delivery-btn">
                    <i class="fas fa-plus"></i> New Delivery Note
                </button>
            </div>
            
            <div class="table-container">
                <table class="delivery-table">
                    <thead>
                        <tr>
                            <th>Delivery #</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="delivery-tbody">
                        <tr>
                            <td colspan="6" class="text-center text-muted">Loading delivery notes...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
