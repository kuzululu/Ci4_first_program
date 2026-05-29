<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

// call the model for registration
use App\Models\ModelUserRegistrationModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UserRegistrationController extends BaseController{

protected $userModel;

// for security in update
public function __construct(){
	helper("form");
	$this->userModel = new ModelUserRegistrationModel();
	$this->session = session();
}

public function index()
{
return view("user/login");
}

public function userList(){
// $fetchUser = new ModelUserRegistrationModel();
// $data["users"] = $fetchUser->findAll();
// return view("user/listuser", $data);

$query = $this->request->getGet("query");
if ($query) {
	$data["users"] = $this->userModel->Like("full_name", $query)->orLike("email", $query)->orLike("username", $query)->findAll();
 }else{
 	$data["users"] = $this->userModel->findAll();
 }

 return view("user/listuser", $data);
}

public function userRegistration(){
return view("user/adduser");
}

public function storeUserRegistration(){
$insertReg = new ModelUserRegistrationModel();

// check if username is already exist
$username = $this->request->getPOST("username");
$existingUser = $insertReg->where("username", $username)->first();

// check if email is already exist
$email = $this->request->getPOST("email");
$emailExisting = $insertReg->where("email", $email)->first();

// Email already exists, return with an error message
if ($emailExisting) {
	return redirect()->back()->with("error", "Email is already exists");
}

 // Username already exists, return with an error message
if ($existingUser) {
	return redirect()->back()->with("error", "Username already exist");
}


if ($file = $this->request->getFile("profile_pic")) {
if ($file->isValid() && ! $file->hasMoved()) {
	$newProfilePic = $file->getRandomName();

	// define the directory
	$uploadDirs = "profile_pic/";

	// create directory if not exists
	if (!is_dir($uploadDirs)) {
		mkdir($uploadDirs, 0755, true);
	}

	// move the file directory
	$filepath = $uploadDirs . $newProfilePic;
	$file->move($uploadDirs, $newProfilePic);

	// save the relative to database
	$data["profile_pic"] = $filepath;
 }
}

// encrypt the password
$password = $this->request->getPOST("password");
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$data = array(

"profile_pic" => $newProfilePic ?? null,
"full_name" => $this->request->getPOST("fname"),
"email" => $this->request->getPOST("email"),
"contact" => $this->request->getPOST("contact"),
"username" => $this->request->getPOST("username"),
"password" => $hashedPassword,
"account_type" => "admin"

);

$insertReg->insert($data);

return redirect()->to(base_url("user"))->with("success", "Registered success");

}

public function editUserRegistration($id){
	// $fetchUser = new ModelUserRegistrationModel();
	// $data["user"] = $fetchUser->where("id", $id)->first();
	// return view("user/editUser", $data);

	// if (!is_numeric($id) || $this->userModel->find($id)) {
	// 	throw new PageNotFoundException("List is not found");
	// } 

	//Check if user is logged in and has permissions
	if (!$this->session->has("logged_in")) {
		return redirect()->to(base_url("user"))->with("success", "Logged in first");
	}

	// load the data
	$data["user"] = $this->userModel->find($id);
	return view("user/edituser", $data);
}

public function updateUserRegistration($id){
	$updateUser = new ModelUserRegistrationModel();
	$db = db_connect();

	if ($file = $this->request->getFile("profile_pic")) {
		if ($file->isValid() && ! $file->hasMoved()) {
			$newProfilePic = $file->getRandomName();

			$uploadDirs = "profile_pic/";

			if (!is_dir($uploadDirs)) {
				mkdir($uploadDirs, 0755, true);
			}

			$filepath = $uploadDirs . $newProfilePic;
			$file->move($uploadDirs, $newProfilePic);

			$data["profile_pic"] = $filepath;
		}
	}

	if (!empty($_FILES["profile_pic"]["name"])) {
		$db->query("UPDATE tbl_users SET profile_pic = '$newProfilePic' WHERE id = '$id'");
	}	

	 // Encrypt the password only if a new password is provided
	$password = $this->request->getPOST("password");
	if (!empty($password)) {
		$hashedPassword = password_hash($password, PASSWORD_BCRYPT);
		$data["password"] = $hashedPassword;
	}

	$data = array(

		"full_name" => $this->request->getPOST("fname"),
		"email" => $this->request->getPOST("email"),
		"contact" => $this->request->getPOST("contact"),
		"username" => $this->request->getPOST("username")
	);

	$updateUser->update($id, $data);
	return redirect()->to(base_url("user/listView"))->with("success", "User updated succesfull");
}

public function deleteUserRegistration($id){
	$deleteUser = new ModelUserRegistrationModel();
	$deleteUser->delete($id);

	return redirect()->to(base_url("user/listView"))->with("success", "User Profile is deleted!!");
}

public function login(){
	$loginModel = new ModelUserRegistrationModel();

	 // Get the posted username and password
  $username = $this->request->getPost('userLog');
  $password = $this->request->getPost('passLog');

  // Find user by username
  $user = $loginModel->where("username", $username)->first();

  // verify if password exist and matches
  if ($user && password_verify($password, $user['password'])) {
   // Set user session
   session()->set([
       'user_id' => $user['id'],
       'username' => $user['username'],
       'logged_in' => true
   ]);
  return redirect()->to(base_url("students"))->with("success", "Login successful");
}else{
	 return redirect()->to(base_url("user"))->with("success", "Invalid username or password");
 }
} //<-- error in this code in invalid username or password


// logout function
public function logout(){
	$session = session();
	$session->destroy();
	return redirect()->to(base_url("user"))->with("success", "Logged out");
}

}
