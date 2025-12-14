<?php
require_once __DIR__ . '/../classes/Quotation.php';
require_once __DIR__ . '/../classes/Setting.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die('Invalid quotation ID');
}

$quotation = new Quotation();
$setting = new Setting();

$quotationData = $quotation->getWithItems($id);
if (!$quotationData) {
    die('Quotation not found');
}

$business = $setting->getBusinessInfo();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation - <?= htmlspecialchars($quotationData['quotation_number']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #1E293B;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .quotation {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #E2E8F0;
        }
        
        .company-info h1 {
            font-size: 24px;
            font-weight: 700;
            color: #4F46E5;
            margin-bottom: 8px;
        }
        
        .company-info p {
            color: #64748B;
            font-size: 13px;
        }
        
        .quotation-info {
            text-align: right;
        }
        
        .quotation-info h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 8px;
        }
        
        .quotation-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 16px;
            color: #4F46E5;
            font-weight: 600;
        }
        
        .quotation-date {
            color: #64748B;
            font-size: 13px;
            margin-top: 4px;
        }
        
        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .detail-section h3 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .detail-section p {
            font-size: 14px;
            color: #1E293B;
            margin-bottom: 4px;
        }
        
        .valid-until {
            background: #FEF3C7;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-size: 13px;
            color: #92400E;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        th {
            background: #F8FAFC;
            padding: 14px 16px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
            font-weight: 600;
            border-bottom: 1px solid #E2E8F0;
        }
        
        th:last-child,
        td:last-child {
            text-align: right;
        }
        
        td {
            padding: 16px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 14px;
        }
        
        .item-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: #64748B;
        }
        
        .totals {
            display: flex;
            justify-content: flex-end;
        }
        
        .totals-table {
            width: 300px;
        }
        
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 14px;
        }
        
        .totals-row.total {
            border-top: 2px solid #E2E8F0;
            margin-top: 10px;
            padding-top: 16px;
            font-size: 18px;
            font-weight: 700;
            color: #4F46E5;
        }
        
        .notes {
            margin-top: 40px;
            padding: 20px;
            background: #F8FAFC;
            border-radius: 8px;
        }
        
        .notes h4 {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
            margin-bottom: 10px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
            text-align: center;
            color: #64748B;
            font-size: 12px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-approved { background: #ECFDF5; color: #059669; }
        .status-rejected { background: #FEE2E2; color: #DC2626; }
        
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: #4F46E5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        
        .print-btn:hover {
            background: #4338CA;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .quotation {
                box-shadow: none;
                padding: 0;
            }
            
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Print Quotation
    </button>
    
    <div class="quotation">
        <div class="header">
            <div class="company-info">
                <h1><?= htmlspecialchars($business['name']) ?></h1>
                <p><?= nl2br(htmlspecialchars($business['address'])) ?></p>
                <?php if ($business['phone']): ?>
                <p>Tel: <?= htmlspecialchars($business['phone']) ?></p>
                <?php endif; ?>
                <?php if ($business['email']): ?>
                <p>Email: <?= htmlspecialchars($business['email']) ?></p>
                <?php endif; ?>
            </div>
            <div class="quotation-info">
                <h2>QUOTATION</h2>
                <div class="quotation-number"><?= htmlspecialchars($quotationData['quotation_number']) ?></div>
                <div class="quotation-date">Date: <?= date('F d, Y', strtotime($quotationData['created_at'])) ?></div>
                <div style="margin-top: 8px;">
                    <span class="status-badge status-<?= $quotationData['status'] ?>"><?= $quotationData['status'] ?></span>
                </div>
            </div>
        </div>
        
        <div class="details">
            <div class="detail-section">
                <h3>Prepared For</h3>
                <p><strong><?= htmlspecialchars($quotationData['client_name'] ?? 'N/A') ?></strong></p>
                <?php if (!empty($quotationData['client_email'])): ?>
                <p><?= htmlspecialchars($quotationData['client_email']) ?></p>
                <?php endif; ?>
                <?php if (!empty($quotationData['client_phone'])): ?>
                <p><?= htmlspecialchars($quotationData['client_phone']) ?></p>
                <?php endif; ?>
            </div>
            <div class="detail-section">
                <h3>Prepared By</h3>
                <p><strong><?= htmlspecialchars($business['name']) ?></strong></p>
            </div>
        </div>
        
        <?php if (!empty($quotationData['valid_until'])): ?>
        <div class="valid-until">
            <strong>Valid Until:</strong> <?= date('F d, Y', strtotime($quotationData['valid_until'])) ?>
        </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Unit</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($quotationData['items'] as $item): ?>
                <tr>
                    <td>
                        <div><?= htmlspecialchars($item['product_name']) ?></div>
                        <div class="item-code"><?= htmlspecialchars($item['product_code']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($item['unit']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= $business['currency'] ?> <?= number_format($item['price'], 2) ?></td>
                    <td><?= $business['currency'] ?> <?= number_format($item['total'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="totals">
            <div class="totals-table">
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span><?= $business['currency'] ?> <?= number_format($quotationData['subtotal'], 2) ?></span>
                </div>
                <?php if ($quotationData['discount_value'] > 0): ?>
                <div class="totals-row">
                    <span>Discount</span>
                    <span>- <?= $business['currency'] ?> <?= number_format($quotationData['discount_value'], 2) ?></span>
                </div>
                <?php endif; ?>
                <div class="totals-row total">
                    <span>Total</span>
                    <span><?= $business['currency'] ?> <?= number_format($quotationData['total'], 2) ?></span>
                </div>
            </div>
        </div>
        
        <?php if (!empty($quotationData['notes'])): ?>
        <div class="notes">
            <h4>Notes</h4>
            <p><?= nl2br(htmlspecialchars($quotationData['notes'])) ?></p>
        </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>Thank you for your interest in our products!</p>
            <p style="margin-top: 8px;">This quotation is valid until the date specified above.</p>
        </div>
    </div>
</body>
</html>
