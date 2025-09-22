<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Customers</h4>
  <a class="btn btn-primary" href="<?php echo site_url('customers/create'); ?>">Add Customer</a>
</div>
<div class="card">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
        <tr>
          <td><?php echo $c->id; ?></td>
          <td><?php echo htmlspecialchars($c->name); ?></td>
          <td><?php echo htmlspecialchars($c->phone); ?></td>
          <td><?php echo htmlspecialchars($c->email); ?></td>
          <td>
            <a class="btn btn-sm btn-secondary" href="<?php echo site_url('customers/edit/'.$c->id); ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?php echo site_url('customers/delete/'.$c->id); ?>" onclick="return confirm('Delete this customer?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer small text-muted">Total: <?php echo count($customers); ?></div>
</div>


