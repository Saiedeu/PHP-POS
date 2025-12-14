<div id="settings" class="tab-content">
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-building"></i> Business Information</h4>
        </div>
        <div class="card-body">
            <form id="business-info-form">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label" for="business-name">Business Name</label>
                        <input type="text" class="form-control" id="business-name" name="business_name" placeholder="Your business name">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="business-phone">Phone Number</label>
                        <input type="text" class="form-control" id="business-phone" name="business_phone" placeholder="+974 XXXX XXXX">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="business-email">Email Address</label>
                        <input type="email" class="form-control" id="business-email" name="business_email" placeholder="info@yourbusiness.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="business-website">Website</label>
                        <input type="text" class="form-control" id="business-website" name="business_website" placeholder="www.yourbusiness.com">
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label" for="business-address">Address</label>
                        <textarea class="form-control" id="business-address" name="business_address" rows="3" placeholder="Your business address"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tax-number">Tax Number / CR Number</label>
                        <input type="text" class="form-control" id="tax-number" name="tax_number" placeholder="Tax/CR Number">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="currency">Currency</label>
                        <select class="form-control" id="currency" name="currency">
                            <option value="QAR">QAR - Qatari Riyal</option>
                            <option value="USD">USD - US Dollar</option>
                            <option value="EUR">EUR - Euro</option>
                            <option value="GBP">GBP - British Pound</option>
                            <option value="AED">AED - UAE Dirham</option>
                            <option value="SAR">SAR - Saudi Riyal</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-tags"></i> Categories</h4>
        </div>
        <div class="card-body">
            <div class="d-flex gap-3 mb-4">
                <input type="text" class="form-control" id="new-category-name" placeholder="New category name" style="max-width: 300px;">
                <button class="btn btn-primary" id="add-category-btn">
                    <i class="fas fa-plus"></i> Add Category
                </button>
            </div>
            <div id="categories-list" class="d-flex gap-2" style="flex-wrap: wrap;">
                <span class="badge badge-secondary">Loading categories...</span>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h4 class="card-title"><i class="fas fa-users-cog"></i> User Management</h4>
        </div>
        <div class="card-body">
            <div class="controls-bar mb-4">
                <button class="btn btn-primary" id="add-user-btn">
                    <i class="fas fa-plus"></i> Add User
                </button>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="users-tbody">
                        <tr>
                            <td colspan="4" class="text-center text-muted">Loading users...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
