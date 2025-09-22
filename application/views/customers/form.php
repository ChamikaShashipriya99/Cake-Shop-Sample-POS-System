<div class="card">
  <div class="card-body">
    <h4 class="card-title"><?php echo $customer ? 'Edit' : 'Add'; ?> Customer</h4>
    <?php echo form_open($customer ? 'customers/update/'.$customer->id : 'customers/store'); ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" value="<?php echo set_value('name', $customer->name ?? ''); ?>" required>
          <div class="text-danger small"><?php echo form_error('name'); ?></div>
        </div>
        <div class="col-md-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control" value="<?php echo set_value('phone', $customer->phone ?? ''); ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?php echo set_value('email', $customer->email ?? ''); ?>">
        </div>
      </div>
      <div class="mt-3">
        <a href="<?php echo site_url('customers'); ?>" class="btn btn-secondary">Back</a>
        <button class="btn btn-primary" type="submit">Save</button>
      </div>
    <?php echo form_close(); ?>
  </div>
</div>


