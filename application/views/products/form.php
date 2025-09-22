<div class="card">
  <div class="card-body">
    <h4 class="card-title"><?php echo $product ? 'Edit' : 'Add'; ?> Product</h4>
    <?php echo form_open_multipart($product ? 'products/update/'.$product->id : 'products/store'); ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" value="<?php echo set_value('name', $product->name ?? ''); ?>" required>
          <div class="text-danger small"><?php echo form_error('name'); ?></div>
        </div>
        <div class="col-md-6">
          <label class="form-label">SKU</label>
          <input type="text" name="sku" class="form-control" value="<?php echo set_value('sku', $product->sku ?? ''); ?>" required>
          <div class="text-danger small"><?php echo form_error('sku'); ?></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-select">
            <option value="">-- None --</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?php echo $c->id; ?>" <?php echo set_select('category_id', $c->id, ($product->category_id ?? null) == $c->id); ?>><?php echo htmlspecialchars($c->name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Price</label>
          <input type="number" step="0.01" name="price" class="form-control" value="<?php echo set_value('price', $product->price ?? '0.00'); ?>" required>
          <div class="text-danger small"><?php echo form_error('price'); ?></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Tax Rate (%)</label>
          <input type="number" step="0.01" name="tax_rate" class="form-control" value="<?php echo set_value('tax_rate', $product->tax_rate ?? '0'); ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Stock</label>
          <input type="number" name="stock_qty" class="form-control" value="<?php echo set_value('stock_qty', $product->stock_qty ?? '0'); ?>" required>
          <div class="text-danger small"><?php echo form_error('stock_qty'); ?></div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Photo</label>
          <input type="file" name="image" class="form-control" accept="image/*">
          <?php if (!empty($product->image_path)): ?>
            <div class="mt-2">
              <img src="<?php echo base_url($product->image_path); ?>" alt="<?php echo htmlspecialchars($product->name); ?>" style="max-height:80px;border-radius:6px;">
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="mt-3">
        <a href="<?php echo site_url('products'); ?>" class="btn btn-secondary">Back</a>
        <button class="btn btn-primary" type="submit">Save</button>
      </div>
    <?php echo form_close(); ?>
  </div>
</div>


