<!-- check if session is set -->
<?php
$session = session();
if (!$session->has("logged_in")) {
  $session->destroy();
	// redirect to login page
  header("location: " .base_url("user"));
  exit;
}

?>

<?php
$this->extend("layout/main.php");
$this->section("body");
?>

<?php if (session()->getFlashdata("success")): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
<?= session()->getFlashdata("success"); ?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg bg-dark bg-gradient">
  <div class="container-fluid">
    <a class="navbar-brand text-light" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link text-light active" aria-current="page" href="<?= base_url('students') ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="<?= base_url('user/listView') ?>">User List</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="<?= base_url('/user/logout') ?>">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-3">
<div class="row">
<div class="col-md-12 p-3">
<h4 class="text-center text-primary fw-bolder text-uppercase">User List</h4>

<form class="mt-3 d-flex" method="GET" action="<?= base_url('user/listView') ?>">
	<input type="search" name="query" class="form-control me-3"> <input type="submit" class="btn btn-outline-primary btn-sm"> <a href="<?= base_url('user/listView') ?>" class="btn-sm ms-2 btn btn-outline-danger">Reset</a>
</form>

<?php if(empty($users)): ?>
<div class="alert alert-warning mt-3" role="alert">
    No Records Found
</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-hover">
	<thead>
		<tr class="text-center">
		<th>Full Name</th>
		<th>Email</th>
		<th>Contact</th>
		<th>Username</th>
		<th>Profile</th>
		<th>Actions</th>
	</tr>
	</thead>
	<tbody>
	 <?php foreach($users as $user): ?>
		<tr class="text-center"> 
			<td><?= $user["full_name"]; ?></td>
			<td><?= $user["email"]; ?></td>
			<td><?= $user["contact"]; ?></td>
			<td><?= $user["username"]; ?></td>
			<td><img src="/profile_pic/<?= $user['profile_pic']; ?>" class="img-fluid" width="100"></td>
			<td>
				<a href="<?= base_url('user/edituser/'.$user['id'].'') ?>" type="button" class="btn btn-outline-success btn-sm">Edit</a>
				<a href="<?= base_url('/user/deleteuser/'.$user['id'].'') ?>" type="button" class="btn btn-outline-danger btn-sm">Delete</a>
			</td>
		</tr>
		<!-- next is login -->
	<?php endforeach; ?>
	</tbody>
</table>
</div>
<?php endif; ?>
</div>
</div>	
</div>

<?php $this->endSection(); ?>