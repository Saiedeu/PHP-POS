<div id="quotation" class="tab-content">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-file-invoice"></i> Quotation Management</h4>
        </div>
        <div class="card-body">
            <div class="controls-bar">
                <div class="search-input" style="flex: 1; position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" class="form-control" id="quotation-search" placeholder="Search quotations..." style="padding-left: 2.5rem;">
                </div>
                <div class="filter-group">
                    <select class="form-control" id="quotation-status-filter">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="converted">Converted</option>
                    </select>
                </div>
                <button class="btn btn-primary" id="add-quotation-btn">
                    <i class="fas fa-plus"></i> New Quotation
                </button>
            </div>
            
            <div class="table-container">
                <table class="quotation-table">
                    <thead>
                        <tr>
                            <th>Quote #</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="quotation-tbody">
                        <tr>
                            <td colspan="6" class="text-center text-muted">Loading quotations...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
