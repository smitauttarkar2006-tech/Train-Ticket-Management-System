<?php
// Invoice template for PDF generation
// Uses $invoice_booking array when available
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #2c3e50;
            margin: 0;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .info-section {
            flex: 1;
        }
        .info-section strong {
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table th {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            text-align: left;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <h1>TRAIN TICKET INVOICE</h1>
        </div>
        
        <div class="invoice-info">
            <div class="info-section">
                <strong>Invoice Details:</strong><br>
                Invoice #: <?php echo isset($invoice_booking['id']) ? htmlspecialchars($invoice_booking['id']) : 'BK001'; ?><br>
                Date: <?php echo date('Y-m-d'); ?><br>
            </div>
            <div class="info-section">
                <strong>Passenger Details:</strong><br>
                Name: <?php echo isset($invoice_booking['passenger_name']) ? htmlspecialchars($invoice_booking['passenger_name']) : '[Passenger Name]'; ?><br>
                Email: <?php echo isset($invoice_booking['passenger_email']) ? htmlspecialchars($invoice_booking['passenger_email']) : '[Passenger Email]'; ?><br>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo isset($invoice_booking['train_name']) ? htmlspecialchars($invoice_booking['train_name']) : 'Train Ticket'; ?></td>
                    <td>1</td>
                    <td><?php echo isset($invoice_booking['total_price']) ? '$' . number_format($invoice_booking['total_price'], 2) : '$0.00'; ?></td>
                    <td><?php echo isset($invoice_booking['total_price']) ? '$' . number_format($invoice_booking['total_price'], 2) : '$0.00'; ?></td>
                </tr>
                <tr>
                    <td>Service Fee</td>
                    <td>1</td>
                    <td>$5.00</td>
                    <td>$5.00</td>
                </tr>
            </tbody>
        </table>
        
        <div class="total">
            Total Amount: <?php echo isset($invoice_booking['total_price']) ? '$' . number_format($invoice_booking['total_price'] + 5, 2) : '$0.00'; ?>
        </div>
        
        <div class="footer">
            <p>Thank you for booking with Train Ticket Management System!</p>
            <p>For support, contact: support@trainticket.com</p>
        </div>
    </div>
</body>
</html>
