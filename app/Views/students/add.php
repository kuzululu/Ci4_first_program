<?php

$this->extend("layout/main.php"); // <= locates the directories
$this->section("body"); //rendering inside the first extend method

?>
<div class="container mt-3">
	<div class="row">
		<div class="col-md-2"></div>
<div class="col-md-8">
 <h4 class="text-uppercase text-primary fw-bolder animate fadeIn animated text-center pulse slow infinite">Add Student</h4>
 <form class="border p-2 row needs-validation" novalidate="" action="<?= base_url('students/store') ?>" method="POST" enctype="multipart/form-data">

 	<div class="col-md-4 mb-3">
 		<label>Profile</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="fa text-light fa-users"></i></span>
				<input type="file" name="stdProfile" accept="image/*" class="form-control" required="">
 		</div>
 	</div>

 	<div class="col-md-8 mb-3">
 		<label>Student Name:</label>
 		<div class="input-group">
 			<span class="input-group-text bg-info bg-gradient"><i class="fa fa-user text-light"></i></span>
 			<input type="text" name="stdName" class="form-control" required="">
 		</div>
 	</div>

 	<div class="col-md-4 mb-3">
 		<label>Student ID</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="text-light fa fa-id-card"></i></span>
				<input type="text" name="stdId" class="form-control" required="" value="<?= $stdIdNum; ?>" readonly="">
 		</div>
 	</div>

 	<div class="col-md-4 mb-3">
 		<label>Section</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="text-light fa fa-users"></i></span>
				<input type="text" name="stdSection" class="form-control" required="">
 		</div>
 	</div>

 	<div class="col-md-4 mb-3">
 		<label>Course</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="fa text-light fa-school"></i></span>
				<input type="text" name="stdCourse" class="form-control" required="">
 		</div>
 	</div>

 		<div class="col-md-6 mb-3">
 		<label>Batch</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="text-light fa fa-users"></i></span>
				<input type="text" name="stdBatch" class="form-control" required="">
 		</div>
 	</div>

 	<div class="col-md-6 mb-3">
 		<label>Grade Level</label>
 		<div class="input-group">
				<span class="input-group-text bg-info bg-gradient"><i class="fa fa-list text-light"></i></span>
				<input type="text" name="stdGradeLevel" class="form-control" required="">
 		</div>
 	</div>

 	<div class="col-md-12 text-end">
 		<input type="submit" class="btn btn-outline-info btn-sm" value="Add"> <a href="<?= base_url('students') ?>" type="button" class="btn btn-outline-danger btn-sm">Back</a>
 	</div>

 </form>
</div>
<div class="col-md-2"></div>
	</div>
</div>

<?php $this->endSection(); ?>