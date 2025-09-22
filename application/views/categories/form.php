<div class="card">
  <div class="card-body">
    <h4 class="card-title"><?php echo $category ? 'Edit' : 'Add'; ?> Category</h4>
    <?php echo form_open($category ? 'categories/update/'.$category->id : 'categories/store'); ?>
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo set_value('name', $category->name ?? ''); ?>" required>
        <div class="text-danger small"><?php echo form_error('name'); ?></div>
      </div>
      <a href="<?php echo site_url('categories'); ?>" class="btn btn-secondary">Back</a>
      <button class="btn btn-primary" type="submit">Save</button>
    <?php echo form_close(); ?>
  </div>
 </div>


