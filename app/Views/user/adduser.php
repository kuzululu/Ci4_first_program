<?php
	$this->extend("layout/main.php");
	$this->section("body");
?>

<nav class="navbar navbar-expand-lg bg-dark bg-gradient">
  <div class="container-fluid">
    <a class="navbar-brand text-light" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link text-light active" aria-current="page" href="<?= base_url('user') ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="<?= base_url('/user/listView') ?>">User List</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-3">
	<div class="row">
		<div class="col-md-2"></div>
		<div class="col-md-8 border border-dark border-1 p-3">
			<h4 class="text-primary text-center animated fadeIn slow infinite">Registration</h4>
			<form class="row needs-validation" novalidate="" method="POST" action="<?= base_url('user/register') ?>" enctype="multipart/form-data">
				
			<div class="col-md-4 mb-3">
				<label>Profile Picture</label>
				<div class="input-group">
					<span class="input-group-text bg-dark bg-gradient"><i class="fa fa-file text-light"></i></span>
					<input type="file" name="profile_pic" accept="image/*" class="form-control">
				</div>
			</div>

			<div class="col-md-8 mb-3">
				<label>Full Name</label>
				<div class="input-group">
					<span class="input-group-text bg-dark bg-gradient"><i class="text-light fa fa-user"></i></span>
					<input type="text" name="fname" class="form-control" pattern="[a-zA-Z ]+" class="form-control" required="">
				</div>
			</div>

			<div class="col-md-6 mb-3">
				<label>Email</label>
				<div class="input-group">
					<span class="input-group-text bg-dark bg-gradient"><i class="text-light fa fa-envelope"></i></span>
					<input type="text" name="email" class="form-control" class="form-control" required="">
				</div>
			</div>

				<div class="col-md-6 mb-3">
				<label>Contact</label>
				<div class="input-group">
					<span class="input-group-text bg-dark bg-gradient"><i class="text-light fa fa-phone-alt"></i></span>
					<input type="number" name="contact" class="form-control number" maxlength="11" min="0" minlength="8" step="1" required="">
				</div>
			</div>

			<div class="col-md-6 mb-3">
				<label>Username</label>
				<div class="input-group">
					<span class="input-group-text bg-dark bg-gradient"><i class="fa fa-user text-light"></i></span>
					<input type="text" name="username" class="form-control" pattern="[a-zA-Z ]+" required="">
				</div>
			</div>

			<div class="col-md-6 mb-3">
				<label>Password</label>	
					<div class="input-group">
						<span class="input-group-text bg-dark bg-gradient"><i class="fa fa-lock text-light"></i></span>
						<input type="password" pattern="^(?=.*[A-Z]).{8,}$" name="password" required="" class="form-control togglePassword">
						<span class="bg-dark bg-gradient input-group-text toggleIcon">
							<i class="text-light fa fa-eye-slash d-none hide_eyes"></i>
							<i class="text-light fa fa-eye show_eyes"></i>
						</span>
					</div>
			</div>

			<div class="col-md-12 mb-2">
				<input type="submit" class="btn btn-outline-dark bg-gradient btn-sm" value="Register"> <a href="<?= base_url('user') ?>" type="button" class="btn btn-outline-danger bg-gradient btn-sm">Back</a>
			</div>

			</form>
		</div>
		<div class="col-md-2"></div>
	</div>	
</div>

<?php $this->endSection(); ?>