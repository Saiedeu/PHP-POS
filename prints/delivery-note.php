<?php
require_once __DIR__ . '/../classes/Delivery.php';
require_once __DIR__ . '/../classes/Setting.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die('Invalid delivery ID');
}

$delivery = new Delivery();
$setting = new Setting();

$deliveryData = $delivery->getWithItems($id);
if (!$deliveryData) {
    die('Delivery note not found');
}

$business = $setting->getBusinessInfo();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Note - <?= htmlspecialchars($deliveryData['delivery_number']) ?></title>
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
        
        .delivery-note {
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
        
        .delivery-info {
            text-align: right;
        }
        
        .delivery-info h2 {
            font-size: 24px;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 8px;
        }
        
        .delivery-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 16px;
            color: #4F46E5;
            font-weight: 600;
        }
        
        .delivery-date {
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
        
        .notes {
            margin-top: 30px;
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
        
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid #E2E8F0;
        }
        
        .signature-box {
            text-align: center;
        }
        
        .signature-line {
            border-top: 1px solid #1E293B;
            margin-top: 60px;
            padding-top: 10px;
            font-size: 12px;
            color: #64748B;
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
        .status-delivered { background: #ECFDF5; color: #059669; }
        .status-cancelled { background: #FEE2E2; color: #DC2626; }
        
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
            
            .delivery-note {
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
        <i class="fas fa-print"></i> Print Delivery Note
    </button>
    
    <div class="delivery-note">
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
            <div class="delivery-info">
                <h2>DELIVERY NOTE</h2>
                <div class="delivery-number"><?= htmlspecialchars($deliveryData['delivery_number']) ?></div>
                <div class="delivery-date">Date: <?= date('F d, Y', strtotime($deliveryData['delivery_date'])) ?></div>
                <div style="margin-top: 8px;">
                    <span class="status-badge status-<?= $deliveryData['status'] ?>"><?= $deliveryData['status'] ?></span>
                </div>
            </div>
        </div>
        
        <div class="details">
            <div class="detail-section">
                <h3>Deliver To</h3>
                <p><strong><?= htmlspecialchars($deliveryData['client_name'] ?? 'N/A') ?></strong></p>
                <?php if (!empty($deliveryData['client_phone'])): ?>
                <p><?= htmlspecialchars($deliveryData['client_phone']) ?></p>
                <?php endif; ?>
                <?php if (!empty($deliveryData['delivery_address'])): ?>
                <p><?= nl2br(htmlspecialchars($deliveryData['delivery_address'])) ?></p>
                <?php endif; ?>
            </div>
            <div class="detail-section">
                <h3>From</h3>
                <p><strong><?= htmlspecialchars($business['name']) ?></strong></p>
                <p><?= nl2br(htmlspecialchars($business['address'])) ?></p>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>Unit</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($deliveryData['items'] as $item): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                        <div><?= htmlspecialchars($item['product_name']) ?></div>
                        <div class="item-code"><?= htmlspecialchars($item['product_code']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($item['unit']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (!empty($deliveryData['notes'])): ?>
        <div class="notes">
            <h4>Notes</h4>
            <p><?= nl2br(htmlspecialchars($deliveryData['notes'])) ?></p>
        </div>
        <?php endif; ?>
        
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">
                    Delivered By (Signature & Date)
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    Received By (Signature & Date)
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Please inspect items upon delivery. Report any discrepancies immediately.</p>
        </div>
    </div>
</body>
</html>
