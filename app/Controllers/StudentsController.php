<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

// call the model
use App\Models\StudentsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class StudentsController extends BaseController
{

protected $studentModel;

// for security in update
public function __construct(){
	helper("form");
	$this->studentModel = new StudentsModel();
	$this->session = session(); 
}


//set up the files that created in views folder inside the students folder are all the files with its functions index function name means the home page
public function index()
{	
// $fetchStudent = new StudentsModel();
// $data["students"] = $fetchStudent->findAll();
// return view("students/list", $data);

$query = $this->request->getGet("query");
if ($query) {
	$data["students"] = $this->studentModel->Like("std_name", $query)->orLike("std_course", $query)->findAll();
 }else{
 	$data["students"] = $this->studentModel->findAll();
 }
 return view("students/list", $data);
}

// this function is for view only where we will submit
public function createStudent(){
// auto generated student id
$data["stdIdNum"] = "200_" . uniqid();
return view("students/add", $data);
}

// insert value to database
public function storeStudent(){
// call the class of StudentsModel
$insertStudents = new StudentsModel();
// create an array and inside the array put the fields

// for uploading file(filename)
if ($file = $this->request->getFile("stdProfile")) {

// checking of the file
if ($file->isValid() && ! $file->hasMoved()) {
$newStdProfile = $file->getRandomName();

//define the directory where the file will be moved
$uploadDir = "uploads/";

// create directory if not exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// move the file to the directory
$filepath = $uploadDir . $newStdProfile;
$file->move($uploadDir, $newStdProfile);

// save the relative path to the database
$data["std_profile"] = $filepath;
 }
}


$data = array(
// format syntax
// "name_fields in database" => $this->request->getPOST("name attribute of the form");
"std_profile" => $newStdProfile, //<= to insert the file upload to database
"std_name" => $this->request->getPOST("stdName"),
"std_id" => $this->request->getPOST("stdId"),
"std_section" => $this->request->getPOST("stdSection"),
"std_course" => $this->request->getPOST("stdCourse"),
"std_batch" =>	$this->request->getPOST("stdBatch"),
"std_grade_level" => $this->request->getPOST("stdGradeLevel")
);

$insertStudents->insert($data); //this line is equal to insert into query then the array are the fields

// if success
return redirect()->to(base_url("students"))->with("success", "Student Added Successfully");
}

// display the form
public function editStudent($id){
// validate ID
if(!is_numeric($id) || !$this->studentModel->find($id)){
	throw new PageNotFoundException("List is not found");
}

// Check if user is logged in and has permissions
if (!$this->session->has("logged_in")) {
	return redirect()->to(base_url("user"))->with("success", "Logged in first");
}
// load the data
$data["student"] = $this->studentModel->find($id);
return view("students/edit", $data);
}

// update value in database
public function updateStudent($id){
$updateStudent = new StudentsModel();
$db = db_connect();

if ($file = $this->request->getFile("stdProfile")) {
if ($file->isValid() && ! $file->hasMoved()) {
$newStdProfile = $file->getRandomName();

// define the directory where the file will be moved
$uploadDir = "uploads/";

// create directory if not exist 
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// move the  file to the directory
$filepath = $uploadDir . $newStdProfile;
$file->move($uploadDir, $newStdProfile);

// save the relative path to database
$data["std_profile"] = $filepath;
 }
}

// check if upload is not empty it must be update but if none or empty still the same file
if (!empty($_FILES["stdProfile"]["name"])) {
$db->query("UPDATE tbl_students SET std_profile = '$newStdProfile' WHERE id='$id'");
}

$data = array(
// format syntax
// "name_fields in database" => $this->request->getPOST("name attribute of the form");
"std_name" => $this->request->getPOST("stdName"),
"std_id" => $this->request->getPOST("stdId"),
"std_section" => $this->request->getPOST("stdSection"),
"std_course" => $this->request->getPOST("stdCourse"),
"std_batch" =>	$this->request->getPOST("stdBatch"),
"std_grade_level" => $this->request->getPOST("stdGradeLevel")
);

$updateStudent->update($id, $data);    	

return redirect()->to(base_url("students"))->with("success", "Student Update Successfully");

}

// delete the data
public function deleteStudent($id){
$deleteStudent = new StudentsModel();
$deleteStudent->delete($id);

return redirect()->to(base_url("students"))->with("success", "Student Deleted Successfully");
}

}
