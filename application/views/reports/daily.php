<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Daily Sales - <?php echo date('Y-m-d'); ?></h4>
</div>
<div class="row mb-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="text-muted">Orders</div>
        <div class="fs-4 fw-bold"><?php echo (int)($summary->orders_count ?? 0); ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="text-muted">Total Sales</div>
        <div class="fs-4 fw-bold">$<?php echo number_format((float)($summary->total_sales ?? 0),2); ?></div>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>Product</th>
          <th class="text-end">Quantity</th>
          <th class="text-end">Sales</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $i): ?>
        <tr>
          <td><?php echo htmlspecialchars($i->product_name); ?></td>
          <td class="text-end"><?php echo (int)$i->qty; ?></td>
          <td class="text-end">$<?php echo number_format((float)$i->sales,2); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>


