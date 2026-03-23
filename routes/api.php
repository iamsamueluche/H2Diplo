<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// profile apis
Route::resource('profiles', 'API\ProfileController');
Route::get('singleprofile/{id}', 'API\ProfileController@singleProfile');
Route::get('singleprofilechat/{type}', 'API\ChatController@singleProfileChat');
Route::put('updateprofile/{id}', 'API\ProfileController@update');
Route::get('searchchatprofiles/{search}/{type}', 'API\ProfileController@searchchatprofiles');
Route::get('searchprofiles/{search}', 'API\ProfileController@searchprofiles');
// chat apis
Route::post('addchat', 'API\ChatController@store');
Route::get('deletechat/{id}', 'API\ChatController@destroy');
Route::get('fetchchat/{id}/{send}', 'API\ChatController@singleChats');
Route::get('mychats/{id}', 'API\ChatController@myChats');


Route::get('allspeakers', 'API\ChatController@allSpeakers');

// myevents apis
Route::get('myevents/{id}', 'API\MyEventsController@show');
Route::post('addmyevent', 'API\MyEventsController@store');
Route::get('deletemyevent/{id}', 'API\MyEventsController@destroy');
// my schedules apis
Route::post('createschedule', 'API\MySchedulesController@store');
Route::get('myschedules/{id}', 'API\MySchedulesController@myschedules');
Route::get('deletemyschedule/{id}', 'API\MySchedulesController@destroy');
// myevents apis
Route::get('events', 'API\EventController@index');
Route::get('todayevent', 'API\EventController@todayevents');
Route::get('otherevent', 'API\EventController@otherevents');
Route::get('tommorowevent', 'API\EventController@tommorowevents');
// add to mycontacts
Route::post('addcontact', 'API\MyContactsController@store');
Route::get('mycontacts/{id}', 'API\MyContactsController@myContacts');
Route::get('deletecontact/{id}', 'API\MyContactsController@destroy');
// upload profile picture
Route::post('uploadimage', 'API\FileUploadController@upload');

// store push token
Route::post('storetoken', 'API\NotificationsController@store');

// app sponsors
Route::post('createsponsors', 'API\AppSponsorsController@store');
Route::get('appsponsors', 'API\AppSponsorsController@index');
Route::get('appsponsortype/{type}', 'API\AppSponsorsController@getAppSponsorsByType');
// event speakers
Route::get('fetchspeakers/{id}', 'API\EventController@getEventSpeakers');
Route::get('fetchallspeakers', 'API\EventController@getAllSpeakers');
Route::get('onlyspeakers', 'API\EventController@getOnlySpeakers');

// stream apis
Route::resource('allstreams', 'API\StreamController');

Route::post('storestreamchat', 'API\StreamChatController@store');
Route::get('fetchstreamchat/{id}', 'API\StreamChatController@show');
// news 
Route::get('news', 'API\NewsController@index');
// push Notifications
Route::get('pushednotifications', 'API\NotificationsController@pushedNotification');

Route::get('/sync/profiles', 'API\ProfileSyncController@fetch');
Route::post('/sync/mark-synced', 'API\ProfileSyncController@markSynced');
Route::get('/sync/pull', 'API\ProfileSyncController@pull');
