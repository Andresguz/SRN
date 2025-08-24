<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// API Routes
$route['api/tasks'] = 'tasks';
$route['api/tasks/(:num)'] = 'tasks/view/$1';
$route['api/tasks/create'] = 'tasks/create';
$route['api/tasks/update/(:num)'] = 'tasks/update/$1';
$route['api/tasks/delete/(:num)'] = 'tasks/delete/$1';

// Seed Database
$route['seed'] = 'seed';
$route['seed/run'] = 'seed/run';

// Frontend Route - This will be handled by the frontend
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
