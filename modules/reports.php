<div id="reports" class="tab-content">
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-chart-line"></i> Sales Reports</h4>
        </div>
        <div class="card-body">
            <div class="controls-bar">
                <div class="form-group mb-0">
                    <label class="form-label">Report Type</label>
                    <select class="form-control" id="report-type">
                        <option value="sales">Sales Analysis</option>
                        <option value="products">Product Performance</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="date-range-start">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control" id="date-range-end">
                </div>
                <div class="form-group mb-0" style="align-self: flex-end;">
                    <button class="btn btn-primary" id="generate-report-btn">
                        <i class="fas fa-sync"></i> Generate Report
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div id="report-container">
        <div class="empty-state">
            <i class="fas fa-chart-bar"></i>
            <p>Select date range and click Generate Report to view analytics</p>
        </div>
    </div>
</div>

<style>
.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.summary-item {
    background: var(--bg-primary);
    padding: 1.25rem;
    border-radius: var(--radius);
    border-left: 4px solid var(--primary);
}

.summary-item .label {
    display: block;
    font-size: 0.8125rem;
    color: var(--text-secondary);
    margin-bottom: 0.5rem;
}

.summary-item .value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary);
}
</style>
