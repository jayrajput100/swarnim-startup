<?php namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
/*$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');*/
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
// Front End Routes
$routes->match(['get', 'post'], '/',  'frontend\Front::index');
$routes->match(['get', 'post'], '/home',  'frontend\Front::index');
$routes->match(['get', 'post'], '/offering',  'frontend\Front::offerings');
$routes->match(['get', 'post'], '/incubates',  'frontend\Front::incubates');
$routes->match(['get', 'post'], '/recognition',  'frontend\Front::recognition');
$routes->match(['get', 'post'], '/startup',  'frontend\Front::startup');
$routes->match(['get', 'post'], '/fteam',  'frontend\Front::team');
$routes->match(['get', 'post'], '/mentor',  'frontend\Front::mentor');
$routes->match(['get', 'post'], '/industry',  'frontend\Front::industry');
$routes->match(['get', 'post'], '/sic',  'frontend\Front::sic');
$routes->match(['get', 'post'], '/contact',  'frontend\Front::contact');
$routes->match(['get', 'post'], 'front/all_press',  'frontend\Front::all_press');
$routes->match(['get', 'post'], 'front/all_event',  'frontend\Front::all_event');
$routes->match(['get', 'post'], 'front/all_award',  'frontend\Front::all_award');
$routes->match(['get', 'post'], '/apply',  'frontend\Front::apply_now');

// Admin Route 
$routes->get('/admin',                'backend\Admin::login');
$routes->get('/login',                'backend\Admin::login');
$routes->get('/logout',               'backend\Admin::logout',['filter'=>'auth']);
$routes->post('admin/login_code',     'backend\Admin::login_code');

$routes->get('/dashboard',            'backend\Admin::index',['filter'=>'auth']);
$routes->match(['get', 'post'], 'admin/delete',  'backend\Admin::delete',['filter'=>'auth']);
$routes->match(['get', 'post'], 'admin/sort',  'backend\Admin::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'admin/chgpass',  'backend\Admin::chgpass',['filter'=>'auth']);
$routes->match(['get', 'post'], '/profile',  'backend\Admin::profile',['filter'=>'auth']);
$routes->match(['get', 'post'], 'admin/update_profile',  'backend\Admin::update_profile',['filter'=>'auth']);
// Team Routes 
$routes->match(['get', 'post'], 'team/add',  'backend\Team::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'team/list',  'backend\Team::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'team/view',  'backend\Team::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'team/edit',  'backend\Team::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'team/sort',  'backend\Team::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'team/update',  'backend\Team::update',['filter'=>'auth']);

// Media Routes
$routes->match(['get', 'post'], 'media/add',  'backend\Media::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'media/list',  'backend\Media::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'media/view',  'backend\Media::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'media/edit',  'backend\Media::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'media/sort',  'backend\Media::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'media/update',  'backend\Media::update',['filter'=>'auth']);

// Video

$routes->match(['get', 'post'], 'video/add',  'backend\Video::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'video/list',  'backend\Video::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'video/view',  'backend\Video::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'video/edit',  'backend\Video::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'video/sort',  'backend\Video::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'video/update',  'backend\Video::update',['filter'=>'auth']);
// Award Routes

$routes->match(['get', 'post'], 'award/add',  'backend\Award::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'award/list',  'backend\Award::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'award/view',  'backend\Award::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'award/edit',  'backend\Award::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'award/sort',  'backend\Award::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'award/update',  'backend\Award::update',['filter'=>'auth']);

// Mentors Routes

$routes->match(['get', 'post'], 'mentor/add',  'backend\Mentor::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'mentor/list',  'backend\Mentor::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'mentor/view',  'backend\Mentor::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'mentor/edit',  'backend\Mentor::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'mentor/sort',  'backend\Mentor::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'mentor/update',  'backend\Mentor::update',['filter'=>'auth']);

// Sic Routes

$routes->match(['get', 'post'], 'sic/add',  'backend\Sic::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'sic/list',  'backend\Sic::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'sic/view',  'backend\Sic::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'sic/edit',  'backend\Sic::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'sic/sort',  'backend\Sic::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'sic/update',  'backend\Sic::update',['filter'=>'auth']);

// Industry Routes

$routes->match(['get', 'post'], 'industry/add',  'backend\Industry::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'industry/list',  'backend\Industry::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'industry/view',  'backend\Industry::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'industry/edit',  'backend\Industry::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'industry/sort',  'backend\Industry::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'industry/update',  'backend\Industry::update',['filter'=>'auth']);


//Events Routes
$routes->match(['get', 'post'], 'event/add',  'backend\Event::add',['filter'=>'auth']);
$routes->match(['get', 'post'], 'event/list',  'backend\Event::list',['filter'=>'auth']);
$routes->match(['get', 'post'], 'event/view',  'backend\Event::view',['filter'=>'auth']);
$routes->match(['get', 'post'], 'event/edit',  'backend\Event::edit',['filter'=>'auth']);
$routes->match(['get', 'post'], 'event/sort',  'backend\Event::sort',['filter'=>'auth']);
$routes->match(['get', 'post'], 'event/update',  'backend\Event::update',['filter'=>'auth']);
/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
