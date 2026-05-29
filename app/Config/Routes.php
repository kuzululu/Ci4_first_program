<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// students routes to access the directory
// systax parameter = $routes->get("/url or parameter", "Controllername::function name")
$routes->get("/students", "StudentsController::index");
$routes->get("/students/create", "StudentsController::createStudent");
$routes->post("/students/store", "StudentsController::storeStudent");
$routes->get("students/edit/(:any)", "StudentsController::editStudent/$1");
$routes->post("students/update/(:any)", "StudentsController::updateStudent/$1");
$routes->get("students/delete/(:any)", "StudentsController::deleteStudent/$1");

$routes->get("/user", "UserRegistrationController::index");
$routes->get("/user/listView", "UserRegistrationController::userList");
$routes->get("/user/create", "UserRegistrationController::userRegistration");
$routes->post("/user/register", "UserRegistrationController::storeUserRegistration");
$routes->get("/user/edituser/(:any)", "UserRegistrationController::editUserRegistration/$1");
$routes->post("/user/updateuser/(:any)", "UserRegistrationController::updateUserRegistration/$1");
$routes->get("/user/deleteuser/(:any)", "UserRegistrationController::deleteUserRegistration/$1");

// login routes
$routes->get("user/login", "UserRegistrationController::login");
$routes->post("user/login", "UserRegistrationController::login");

// logout routes
$routes->get("user/logout", "UserRegistrationController::logout");