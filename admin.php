<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Link-in-Bio Management</title>
  <link rel="icon" href="https://doku.promo/bl-themes/puleka/img/favicon.png" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <style>
    label {font-weight: bold;}
  </style>
</head>
<body class="bg-light">

<div class="container py-4">

  <!-- Tombol Logout -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0 fw-bold">Link-in-Bio Management</h1>
    <a href="logout.php" class="btn btn-outline-danger">Logout</a>
  </div>

  <!-- Form Konten -->
  <div class="card rounded-4 border-0 shadow p-3 mb-4">
    <div class="card-header bg-transparent fw-bold">Add Content</div>
    <div class="card-body">
      <form id="content-form">
        <div class="mb-3">
          <label>Title</label>
          <input type="text" class="form-control" name="title" required>
        </div>
        <div class="mb-3">
          <label>Image (URL)</label>
          <input type="text" class="form-control" name="image" required>
        </div>
        <div class="mb-3">
          <label>Description:</label>
          <textarea class="form-control" name="description" required></textarea>
        </div>
        <div class="mb-3">
          <label>URL</label>
          <input type="url" class="form-control" name="url" required>
        </div>
        <div class="row">
          <div class="col"><input type="text" class="form-control" name="utm_source" placeholder="UTM Source"></div>
          <div class="col"><input type="text" class="form-control" name="utm_medium" placeholder="UTM Medium"></div>
          <div class="col"><input type="text" class="form-control" name="utm_campaign" placeholder="UTM Campaign"></div>
        </div>
        <button type="submit" class="btn btn-dark mt-3">Save</button>
      </form>
    </div>
  </div>

  <!-- Form Link Sosial -->
  <div class="card rounded-4 border-0 shadow p-3 mb-4">
    <div class="card-header bg-transparent fw-bold">Social Media link</div>
    <div class="card-body">
      <form id="link-form">
        <div class="mb-3">
          <label>Media Social</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
          <label>URL</label>
          <input type="url" class="form-control" name="url" required>
        </div>
        <button type="submit" class="btn btn-dark">Save</button>
      </form>
    </div>
  </div>

  <!-- Data Tersimpan -->
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card border-0 p-2 shadow rounded-4">
        <div class="card-header bg-transparent fw-bold">List of Konten</div>
        <div class="card-body">
          <ul id="content-list-admin" class="list-group list-group-flush small text-secondary"></ul>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card border-0 p-2 shadow rounded-4">
        <div class="card-header bg-transparent fw-bold">List of Link</div>
          <div class="card-body">
            <ul id="links-list-admin" class="list-group list-group-flush small text-secondary"></ul>
          </div>
        </div>
    </div>
  </div>

  <div class="row">
    <h4>Link Click Statistics</h4>
    <div class="col-md-3">
      <div id="total-content-clicks" class="card border-0 shadow rounded-4 mb-3 p-3">
        <span class="small text-secondary mb-2">Total Content Clicks</span><br>
        <h3><span class="badge bg-primary rounded-2">0</span></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div id="total-link-clicks" class="card border-0 shadow rounded-4 mb-3 p-3">
        <span class="small text-secondary mb-2">Total Link Clicks</span><br>
        <h3><span class="badge bg-success rounded-2">0</span></h3>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card border-0 p-2 shadow rounded-4">
          <div class="card-body">
            <ul id="clicks-list-admin" class="list-group list-group-flush"></ul>
          </div>
      </div>
    </div>
  </div>

</div>

<script src="admin.js"></script>
</body>
</html>
