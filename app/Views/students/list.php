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

<?php if (session()->getFlashdata("success")): ?>
<!-- create session to after insert finish -->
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

<div class="container-fluid mt-3">
<div class="row">
<div class="col-md-1"></div>
<div class="col-md-10">

<h4 class="text-uppercase text-primary fw-bolder animate fadeIn animated text-center pulse slow infinite">List of Student</h4>
<a href="<?= base_url('students/create') ?>" class="btn btn-outline-primary btn-sm" type="button">Add Student</a>
<button class="btn btn-outline-primary btn-sm" id="print">Print</button>

<form method="GET" action="<?= base_url("students") ?>" class="mt-3 d-flex">
  <input type="search" name="query" class="form-control"><input type="submit" class="ms-3 btn btn-outline-primary btn-sm" value="Search"> <a href="<?= base_url('students') ?>" class="ms-2 btn btn-outline-danger btn-sm">Reset</a>
</form>

<?php if(empty($students)): ?>
<div class="alert alert-warning mt-3" role="alert">
    No Records Found
</div>
<?php else: ?>
<div class="table-responsive" id="printList">
<table class="table table-hover">
<thead>
<tr class="text-center">
<th>Student ID</th>
<th>Student Profile</th>
<th>Student Name</th>
<th>Section</th>
<th>Course</th>
<th>Batch</th>
<th>Grade Level</th>
<th class="lastChild">Options</th>
</tr>
</thead>

<tbody>
<?php foreach($students as $student): ?>
<tr class="text-center">
<td><?= $student["std_id"]; ?></td>
<td><img src="/uploads/<?= $student['std_profile']; ?>" class="img-fluid" width="100"></td>
<td><?= $student["std_name"]; ?></td>
<td><?= $student["std_section"]; ?></td>
<td><?= $student["std_course"]; ?></td>
<td><?= $student["std_batch"]; ?></td>
<td><?= $student["std_grade_level"]; ?></td>
<td class="lastChild">
	<a href="<?= base_url ('students/edit/'.$student['id'].'') ?>" type="button" class="btn btn-outline-success btn-sm">Edit</a>
	<a href="<?= base_url('students/delete/'.$student['id'].'') ?>" type="button" class="btn btn-outline-danger btn-sm">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>

</div>
<div class="col-md-1"></div>
</div>
</div>


<?php $this->endSection(); ?>