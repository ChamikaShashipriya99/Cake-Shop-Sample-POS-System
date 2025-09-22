<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Receipt #<?php echo htmlspecialchars($order->order_code); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    /* Thermal receipt sizing */
    :root { --receipt-width: 80mm; }
    @page { size: var(--receipt-width) auto; margin: 0; }
    body { margin: 0; }
    .receipt { width: var(--receipt-width); margin: 0 auto; color: #000; }
    .receipt h4 { font-size: 16px; margin: 0; }
    .receipt .meta { font-size: 12px; }
    table.receipt-table { width: 100%; font-size: 12px; border-collapse: collapse; table-layout: fixed; }
    table.receipt-table th, table.receipt-table td { padding: 3px 0; }
    table.receipt-table thead th { border-bottom: 1px solid #000; }
    table.receipt-table tfoot th { border-top: 1px solid #000; }
    /* Column widths for 80mm */
    table.receipt-table thead th:nth-child(1),
    table.receipt-table tbody td:nth-child(1) { width: 50%; }
    table.receipt-table thead th:nth-child(2),
    table.receipt-table tbody td:nth-child(2) { width: 10%; text-align: right; }
    table.receipt-table thead th:nth-child(3),
    table.receipt-table tbody td:nth-child(3) { width: 20%; text-align: right; }
    table.receipt-table thead th:nth-child(4),
    table.receipt-table tbody td:nth-child(4) { width: 20%; text-align: right; }
    @media print { .no-print { display: none !important; } body { margin: 0; } }
  </style>
  <script>
    window.addEventListener('load', function(){ window.print(); });
  </script>
</head>
<body class="p-3">
  <div class="receipt">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h4 class="mb-0">Cake Shop</h4>
      <button class="btn btn-secondary btn-sm no-print" onclick="window.print()">Print</button>
    </div>
    <div class="meta">Order: <strong>#<?php echo htmlspecialchars($order->order_code); ?></strong></div>
    <div class="meta">Date: <?php echo htmlspecialchars($order->created_at); ?></div>

    <table class="receipt-table">
      <thead>
        <tr>
          <th>Item</th>
          <th class="text-end">Qty</th>
          <th class="text-end">Price</th>
          <th class="text-end">Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $i): ?>
        <tr>
          <td><?php echo htmlspecialchars($i->product_name); ?></td>
          <td class="text-end"><?php echo (int)$i->quantity; ?></td>
          <td class="text-end">$<?php echo number_format((float)$i->unit_price,2); ?></td>
          <td class="text-end">$<?php echo number_format((float)$i->line_total,2); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Subtotal</th>
          <th class="text-end">$<?php echo number_format((float)$order->subtotal,2); ?></th>
        </tr>
        <tr>
          <th colspan="3" class="text-end">Discount</th>
          <th class="text-end">$<?php echo number_format((float)$order->discount_amount,2); ?></th>
        </tr>
        <tr>
          <th colspan="3" class="text-end">Tax</th>
          <th class="text-end">$<?php echo number_format((float)$order->tax_amount,2); ?></th>
        </tr>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th class="text-end">$<?php echo number_format((float)$order->total_amount,2); ?></th>
        </tr>
      </tfoot>
    </table>

    <div class="mb-2" style="font-size:12px;">
      <div class="fw-semibold">Payments</div>
      <?php foreach ($payments as $p): ?>
        <div class="d-flex justify-content-between"><span><?php echo htmlspecialchars(strtoupper($p->method)); ?></span><span>$<?php echo number_format((float)$p->amount,2); ?></span></div>
      <?php endforeach; ?>
    </div>

    <div class="no-print">
      <a class="btn btn-primary" href="<?php echo site_url('pos'); ?>">New Sale</a>
      <a class="btn btn-outline-secondary" href="<?php echo site_url('dashboard'); ?>">Dashboard</a>
    </div>
  </div>
</body>
</html>


