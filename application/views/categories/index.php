<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Categories</h4>
  <a href="<?php echo site_url('categories/create'); ?>" class="btn btn-primary">Add Category</a>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
        <tr>
          <td><?php echo $c->id; ?></td>
          <td><?php echo htmlspecialchars($c->name); ?></td>
          <td>
            <a href="<?php echo site_url('categories/edit/'.$c->id); ?>" class="btn btn-sm btn-secondary">Edit</a>
            <a href="<?php echo site_url('categories/delete/'.$c->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer small text-muted">Total: <?php echo count($categories); ?></div>
</div>


