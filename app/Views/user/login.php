<?php
	$this->extend("layout/main.php"); //<-- locates the directories
	$this->section("body"); //rendering inside the first extend method
?>

<?php if (session()->getFlashdata("success")): ?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
<?= session()->getFlashdata("success"); ?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="container mt-3">
	<div class="row">
		<div class="col-md-4"></div>
		<div class="col-md-4 border border-dark border-1 p-3">
			<h4 class="text-center text-primary fw-bolder">Login</h4>
			<form class="row needs-validation p-3" method="POST" action="<?= base_url('user/login') ?>" novalidate="">
				
				<div class="col-md-12 mb-3">
					<label>Username</label>	
					<div class="input-group">
						<span class="input-group-text bg-dark bg-gradient"><i class="fa fa-user text-light"></i></span>
						<input type="text" pattern="[a-zA-Z ]+" name="userLog" required="" class="form-control">
					</div>
				</div>

				<div class="col-md-12 mb-3">
					<label>Password</label>	
					<div class="input-group">
						<span class="input-group-text bg-dark bg-gradient"><i class="fa fa-lock text-light"></i></span>
						<input type="password" name="passLog" required="" class="form-control togglePassword">
						<span class="bg-dark bg-gradient input-group-text toggleIcon">
							<i class="text-light fa fa-eye-slash d-none hide_eyes"></i>
							<i class="text-light fa fa-eye show_eyes"></i>
						</span>
					</div>
				</div>

				<div class="col-md-12">
					<input type="submit" value="Login" class="btn btn-outline-dark bg-gradient btn-sm">
					<a href="<?= base_url('user/create') ?>" class="btn btn-outline-primary bg-gradient btn-sm">Register</a>
				</div>

			</form>
		</div>
		<div class="col-md-4"></div>
	</div>
</div>


<?php $this->endSection(); ?>