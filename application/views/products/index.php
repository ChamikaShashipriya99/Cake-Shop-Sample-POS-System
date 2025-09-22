<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Products</h4>
  <a href="<?php echo site_url('products/create'); ?>" class="btn btn-primary">Add Product</a>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Photo</th>
          <th>SKU</th>
          <th>Name</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><?php echo $p->id; ?></td>
          <td>
            <?php if (!empty($p->image_path)): ?>
              <img src="<?php echo base_url($p->image_path); ?>" alt="<?php echo htmlspecialchars($p->name); ?>" style="height:40px;width:40px;object-fit:cover;border-radius:6px;">
            <?php else: ?>
              <span class="text-muted">—</span>
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($p->sku); ?></td>
          <td><?php echo htmlspecialchars($p->name); ?></td>
          <td><?php echo number_format((float)$p->price, 2); ?></td>
          <td>
            <?php $qty=(int)$p->stock_qty; ?>
            <?php if ($qty === 0): ?>
              <span class="badge text-bg-danger">Out</span>
            <?php elseif ($qty <= 10): ?>
              <span class="badge text-bg-warning">Low (<?php echo $qty; ?>)</span>
            <?php else: ?>
              <?php echo $qty; ?>
            <?php endif; ?>
          </td>
          <td>
            <a class="btn btn-sm btn-secondary" href="<?php echo site_url('products/edit/'.$p->id); ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?php echo site_url('products/delete/'.$p->id); ?>" onclick="return confirm('Delete this product?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer small text-muted">Total: <?php echo count($products); ?></div>
</div>


