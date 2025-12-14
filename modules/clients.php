<div id="clients" class="tab-content">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-users"></i> Client Management</h4>
        </div>
        <div class="card-body">
            <div class="controls-bar">
                <div class="search-input" style="flex: 1; position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" class="form-control" id="clients-search" placeholder="Search clients..." style="padding-left: 2.5rem;">
                </div>
                <div class="filter-group">
                    <select class="form-control" id="client-type-filter">
                        <option value="">All Types</option>
                        <option value="retail">Retail</option>
                        <option value="wholesale">Wholesale</option>
                        <option value="corporate">Corporate</option>
                    </select>
                </div>
                <button class="btn btn-primary" id="add-client-btn">
                    <i class="fas fa-plus"></i> Add Client
                </button>
            </div>
            
            <div class="table-container">
                <table class="clients-table">
                    <thead>
                        <tr>
                            <th>Client ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Type</th>
                            <th>Balance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="clients-tbody">
                        <tr>
                            <td colspan="6" class="text-center text-muted">Loading clients...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
