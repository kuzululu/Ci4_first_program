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

$this->extend("layout/main.php"); // <= locates the directories
$this->section("body"); //rendering inside the first extend method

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
          <a class="nav-link text-light active" aria-current="page" href="<?= base_url('students') ?>">Home</a>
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
		<div class="col-md-2"></div>
<div class="col-md-8">
 <h4 class="text-uppercase text-primary fw-bolder animate fadeIn animated text-center pulse slow infinite">Edit Student</h4>
 <form class="border p-2 row needs-validation" novalidate="" action="<?= base_url('students/update/'.$student['id'].''); ?>" method="POST" enctype="multipart/form-data">

 	<div class="col-md-4 mb-3">
 		<label>Profile</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="fa text-light fa-users"></i></span>
				<input type="file" name="stdProfile" accept="image/*" class="form-control">
 		</div>
 	</div>

 	<div class="col-md-8 mb-3">
 		<label>Student Name:</label>
 		<div class="input-group">
 			<span class="input-group-text bg-info bg-gradient"><i class="fa fa-user text-light"></i></span>
 			<input type="text" name="stdName" class="form-control" required="" value="<?= $student['std_name']; ?>">
 		</div>
 	</div>

 	<div class="col-md-4 mb-3">
 		<label>Student ID</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="text-light fa fa-id-card"></i></span>
				<input type="text" name="stdId" class="form-control" required="" value="<?= $student['std_id']; ?>" readonly="">
 		</div>
 	</div>

 	<div class="col-md-4 mb-3">
 		<label>Section</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="text-light fa fa-users"></i></span>
				<input type="text" name="stdSection" class="form-control" required="" value="<?= $student['std_section']; ?>">
 		</div>
 	</div>

 	<div class="col-md-4 mb-3">
 		<label>Course</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="fa text-light fa-school"></i></span>
				<input type="text" name="stdCourse" class="form-control" required="" value="<?= $student['std_course']; ?>">
 		</div>
 	</div>

 		<div class="col-md-6 mb-3">
 		<label>Batch</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="text-light fa fa-users"></i></span>
				<input type="text" name="stdBatch" class="form-control" required="" value="<?= $student['std_batch']; ?>">
 		</div>
 	</div>

 	<div class="col-md-6 mb-3">
 		<label>Grade Level</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="fa fa-list text-light"></i></span>
				<input type="text" name="stdGradeLevel" class="form-control" required="" value="<?= $student['std_grade_level']; ?>">
 		</div>
 	</div>

 	<div class="col-md-12 text-end">
 		<input type="submit" class="btn btn-outline-success btn-sm" value="Update"> <a href="<?= base_url('students') ?>" type="button" class="btn btn-outline-danger btn-sm">Back</a>
 	</div>

 </form>
</div>
<div class="col-md-2"></div>
	</div>
</div>

<?php $this->endSection(); ?>