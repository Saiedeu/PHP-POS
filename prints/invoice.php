<?php
require_once __DIR__ . '/../classes/Sale.php';
require_once __DIR__ . '/../classes/Setting.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die('Invalid invoice ID');
}

$sale = new Sale();
$setting = new Setting();

$saleData = $sale->getWithItems($id);
if (!$saleData) {
    die('Invoice not found');
}

$business = $setting->getBusinessInfo();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= htmlspecialchars($saleData['invoice_number']) ?></title>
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
        
        .invoice {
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
        
        .invoice-info {
            text-align: right;
        }
        
        .invoice-info h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 8px;
        }
        
        .invoice-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 16px;
            color: #4F46E5;
            font-weight: 600;
        }
        
        .invoice-date {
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
        
        .detail-section .muted {
            color: #64748B;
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
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
            text-align: center;
            color: #64748B;
            font-size: 12px;
        }
        
        .payment-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #ECFDF5;
            color: #059669;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }
        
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
            
            .invoice {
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
        <i class="fas fa-print"></i> Print Invoice
    </button>
    
    <div class="invoice">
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
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <div class="invoice-number"><?= htmlspecialchars($saleData['invoice_number']) ?></div>
                <div class="invoice-date">Date: <?= date('F d, Y', strtotime($saleData['sale_date'])) ?></div>
            </div>
        </div>
        
        <div class="details">
            <div class="detail-section">
                <h3>Bill To</h3>
                <p><strong><?= htmlspecialchars($saleData['client_name']) ?></strong></p>
            </div>
            <div class="detail-section">
                <h3>Payment Info</h3>
                <p>
                    <span class="payment-badge"><?= htmlspecialchars($saleData['payment_method']) ?></span>
                </p>
                <p class="muted" style="margin-top: 8px;">Cashier: <?= htmlspecialchars($saleData['cashier_name']) ?></p>
            </div>
        </div>
        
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
                <?php foreach ($saleData['items'] as $item): ?>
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
                    <span><?= $business['currency'] ?> <?= number_format($saleData['subtotal'], 2) ?></span>
                </div>
                <?php if ($saleData['discount_value'] > 0): ?>
                <div class="totals-row">
                    <span>Discount</span>
                    <span>- <?= $business['currency'] ?> <?= number_format($saleData['discount_value'], 2) ?></span>
                </div>
                <?php endif; ?>
                <div class="totals-row total">
                    <span>Total</span>
                    <span><?= $business['currency'] ?> <?= number_format($saleData['total'], 2) ?></span>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Thank you for your business!</p>
            <p style="margin-top: 8px;">This is a computer-generated invoice.</p>
        </div>
    </div>
</body>
</html>
