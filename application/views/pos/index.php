<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
<?php endif; ?>
<div class="row">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="card-title mb-0">Products</h5>
          <div style="max-width:280px; width:100%;">
            <input type="text" id="pos-search" class="form-control form-control-sm" placeholder="Search by name or SKU...">
          </div>
        </div>
        <?php if (empty($products)): ?>
          <div class="alert alert-info mb-0">No products available. Please add products first.</div>
        <?php else: ?>
        <div class="row g-2" id="pos-products-grid">
          <?php foreach ($products as $p): ?>
            <div class="col-md-4 pos-product-item" data-name="<?php echo htmlspecialchars(strtolower($p->name)); ?>" data-sku="<?php echo htmlspecialchars(strtolower($p->sku)); ?>">
              <div class="border rounded p-2 h-100 d-flex flex-column">
                <?php if (!empty($p->image_path)): ?>
                  <img src="<?php echo base_url($p->image_path); ?>" alt="<?php echo htmlspecialchars($p->name); ?>" class="mb-2" style="height:140px;object-fit:cover;border-radius:8px;width:100%;">
                <?php endif; ?>
                <div class="d-flex justify-content-between align-items-start mb-1">
                  <div class="fw-semibold"><?php echo htmlspecialchars($p->name); ?></div>
                  <?php $qty=(int)$p->stock_qty; ?>
                  <?php if ($qty === 0): ?>
                    <span class="badge text-bg-danger" title="Out of stock">Out</span>
                  <?php elseif ($qty <= 10): ?>
                    <span class="badge text-bg-warning" title="Low stock">Low (<?php echo $qty; ?>)</span>
                  <?php endif; ?>
                </div>
                <div class="text-muted small mb-2">SKU: <?php echo htmlspecialchars($p->sku); ?> · In stock: <?php echo (int)$p->stock_qty; ?></div>
                <div class="mb-2">$<?php echo number_format((float)$p->price, 2); ?></div>
                <form method="post" action="<?php echo site_url('pos/add'); ?>" class="mt-auto d-flex gap-2 align-items-center">
                  <input type="hidden" name="product_id" value="<?php echo $p->id; ?>">
                  <input type="number" name="quantity" value="1" min="1" max="<?php echo max(1,(int)$p->stock_qty); ?>" class="form-control form-control-sm" style="max-width:90px">
                  <button class="btn btn-sm btn-primary" type="submit" <?php echo ((int)$p->stock_qty <= 0) ? 'disabled' : ''; ?>>Add</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div id="pos-empty" class="text-center text-muted py-3" style="display:none;">No products found for your search.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Cart</h5>
        <?php if (empty($cart)): ?>
          <p class="text-muted">No items in cart.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm align-middle">
              <thead>
                <tr>
                  <th>Item</th>
                  <th class="text-end">Qty</th>
                  <th class="text-end">Price</th>
                  <th class="text-end">Total</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php $subtotal=0; $tax=0; ?>
                <?php foreach ($cart as $c): ?>
                  <?php $line=$c['price']*$c['quantity']; $lineTax=$line*($c['tax_rate']/100); $subtotal+=$line; $tax+=$lineTax; ?>
                  <tr>
                    <td><?php echo htmlspecialchars($c['name']); ?></td>
                    <td class="text-end"><?php echo (int)$c['quantity']; ?></td>
                    <td class="text-end">$<?php echo number_format($c['price'],2); ?></td>
                    <td class="text-end">$<?php echo number_format($line+$lineTax,2); ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-danger" href="<?php echo site_url('pos/remove/'.$c['id']); ?>">✕</a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="3" class="text-end">Subtotal</th>
                  <th class="text-end">$<?php echo number_format($subtotal,2); ?></th>
                  <th></th>
                </tr>
                <tr>
                  <th colspan="3" class="text-end">Tax</th>
                  <th class="text-end">$<?php echo number_format($tax,2); ?></th>
                  <th></th>
                </tr>
                <tr>
                  <th colspan="3" class="text-end">Total</th>
                  <th class="text-end">$<?php echo number_format($subtotal+$tax,2); ?></th>
                  <th></th>
                </tr>
              </tfoot>
            </table>
          </div>
          <form method="post" action="<?php echo site_url('pos/checkout'); ?>" class="mt-2">
            <div class="input-group mb-2">
              <span class="input-group-text">Discount</span>
              <input type="number" step="0.01" min="0" name="discount_amount" class="form-control" placeholder="0.00">
            </div>
            <div class="row g-2 mb-2">
              <div class="col-6">
                <select class="form-select" name="payment_method">
                  <option value="cash">Cash</option>
                  <option value="card">Card</option>
                  <option value="mobile">Mobile</option>
                </select>
              </div>
              <div class="col-6">
                <input type="number" step="0.01" min="0" name="amount_paid" class="form-control" placeholder="Amount paid (optional)">
              </div>
            </div>
            <button class="btn btn-success w-100" type="submit">Checkout (Cash)</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>


<script>
(function(){
  var input = document.getElementById('pos-search');
  if (!input) return;
  var grid = document.getElementById('pos-products-grid');
  var emptyMsg = document.getElementById('pos-empty');
  var items = Array.prototype.slice.call(document.querySelectorAll('.pos-product-item'));
  input.addEventListener('input', function(){
    var q = (this.value || '').toLowerCase().trim();
    if (!q) { items.forEach(function(el){ el.style.display=''; }); if (emptyMsg) emptyMsg.style.display='none'; return; }
    items.forEach(function(el){
      var name = el.getAttribute('data-name') || '';
      var sku = el.getAttribute('data-sku') || '';
      el.style.display = (name.indexOf(q) !== -1 || sku.indexOf(q) !== -1) ? '' : 'none';
    });
    var anyVisible = items.some(function(el){ return el.style.display !== 'none'; });
    if (emptyMsg) emptyMsg.style.display = anyVisible ? 'none' : '';
  });
})();
</script>
