<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cake Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/app.css'); ?>">
</head>
<body>
<?php $seg1 = $this->uri->segment(1); ?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-gradient sticky-top shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo site_url('dashboard'); ?>">
      <i class="bi bi-cupcake"></i>
      <span>Cake SHOP</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link <?php echo ($seg1==='pos')?'active':''; ?>" href="<?php echo site_url('pos'); ?>"><i class="bi bi-bag"></i> POS</a></li>
        <?php if ($this->session->userdata('user_role') === 'admin'): ?>
          <li class="nav-item"><a class="nav-link <?php echo ($seg1==='products')?'active':''; ?>" href="<?php echo site_url('products'); ?>"><i class="bi bi-box"></i> Products</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($seg1==='categories')?'active':''; ?>" href="<?php echo site_url('categories'); ?>"><i class="bi bi-tags"></i> Categories</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($seg1==='customers')?'active':''; ?>" href="<?php echo site_url('customers'); ?>"><i class="bi bi-people"></i> Customers</a></li>
          <li class="nav-item"><a class="nav-link <?php echo ($seg1==='reports')?'active':''; ?>" href="<?php echo site_url('reports/daily'); ?>"><i class="bi bi-graph-up"></i> Daily Sales</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <?php if ($this->session->userdata('user_role') === 'admin'): ?>
          <?php
            $lowProducts = $this->db
              ->order_by('stock_qty', 'asc')
              ->get_where('products', array('stock_qty <=' => 10))
              ->result();
            $lowCount = is_array($lowProducts) ? count($lowProducts) : 0;
            $emptyCount = 0;
            foreach ($lowProducts as $lp) { if ((int)$lp->stock_qty === 0) { $emptyCount++; } }
          ?>
          <div class="nav-item dropdown me-2">
            <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-bell fs-5"></i>
              <?php if ($lowCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?php echo $lowCount; ?>
                </span>
              <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-menu-end p-0" style="min-width:320px;">
              <div class="p-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                  <strong>Inventory Alerts</strong>
                  <span class="badge text-bg-danger">Empty: <?php echo $emptyCount; ?></span>
                </div>
              </div>
              <div style="max-height: 320px; overflow:auto;">
                <?php if ($lowCount === 0): ?>
                  <div class="px-3 py-2 text-muted">All stocks are healthy.</div>
                <?php else: ?>
                  <?php foreach ($lowProducts as $lp): ?>
                    <div class="px-3 py-2 d-flex justify-content-between align-items-center border-bottom">
                      <div class="me-2">
                        <div class="fw-semibold small"><?php echo htmlspecialchars($lp->name); ?></div>
                        <div class="text-muted small">SKU: <?php echo htmlspecialchars($lp->sku); ?></div>
                      </div>
                      <?php if ((int)$lp->stock_qty === 0): ?>
                        <span class="badge text-bg-danger">Out</span>
                      <?php else: ?>
                        <span class="badge text-bg-warning">Low (<?php echo (int)$lp->stock_qty; ?>)</span>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
              <div class="p-2 text-center">
                <a class="btn btn-sm btn-outline-secondary" href="<?php echo site_url('products'); ?>">
                  <i class="bi bi-box"></i> View Products
                </a>
              </div>
            </div>
          </div>
        <?php endif; ?>
        <span class="navbar-text me-2 d-none d-md-inline">Hello, <?php echo $this->session->userdata('user_name'); ?></span>
        <a class="btn btn-light btn-sm" href="<?php echo site_url('auth/logout'); ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </div>
</nav>
<div class="container my-4">

