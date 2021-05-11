<?php

use RealRashid\SweetAlert\Facades\Alert;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Front page
//


Route::get('/','GalleryController@home');
Route::post('/user/login', 'ImageController@logIn');
Route::get('/user/logout', 'ImageController@logOut');

//Gallery


Route::get('/image/firstpaper/{cat}/{date}','ImageController@firstPaper');
Route::get('/image/category/{name}','ImageController@category');

//Vip users
Route::get('/vuser','ImageController@vuser');
Route::post('/vuser/save', 'ImageController@vuser_save');


Route::get('/expired','ImageController@expiredVip');

//
Route::get('/vip/dashboard','ImageController@vipDashboard');
//renew

Route::get('/vip/renew','ImageController@renewForm');
Route::post('/save/renew/vip', 'ImageController@renew_user');
//Post

Route::get('/post','PostController@index');
Route::post('/post/save', 'PostController@post_save');
Route::post('/save/post/comment', 'PostController@saveComment');
Route::get('/post/view/{id}','PostController@view_post');

//user Change Pass
Route::get('/user/change/password','CredentialController@chnageUserPasswordForm');
Route::post('/user/change/password/save','CredentialController@chnageUserPassword');


//Ratings
Route::get('/user/ratings/reaction/{id}','PostController@react');
Route::get('/user/comment/gif/{id}/{postId}','PostController@gifComment');

//Admin



Route::group(['middleware' => 'auth'], function () {

Route::get('/admin/users','ImageController@allusers');
Route::get('/admin','GalleryController@index');
Route::get('/admin/active/users','ImageController@activeUser');
Route::get('/admin/active/user/change-password/{id}','ImageController@activeUserChangePassword');
Route::post('/admin/active/user/password-change/save','ImageController@activeUserChangePasswordSave');
Route::get('/admin/expired/users','ImageController@expireUser');
Route::get('/admin/pending/users','ImageController@pendingUser');
Route::get('/admin/users/activate/{id}','ImageController@activateUser');
Route::get('/admin/pending/activate/{id}','ImageController@activateUser');
Route::get('/admin/pending/activate-pending/{id}','ImageController@pendingActive');
Route::get('/admin/users/deactivate/{id}','ImageController@deactivateUser');
//Route::get('/admin/active/users','ImageController@allactiveusers');
Route::get('/admin/post/list','PostController@post_list');
Route::get('/admin/post/delete/{id}','PostController@post_delete');
Route::get('/admin/all/slider','ImageController@allSlider');
Route::get('/admin/all/home/image','ImageController@allHomeImage');

Route::get('/admin/image/list','GalleryController@index');
Route::get('/admin/add/image','GalleryController@add');
Route::get('/admin/image/delete/{id}','GalleryController@delete');
Route::post('/admin/image/save', 'GalleryController@save')->name('ajaxupload.action');
Route::get('/admin/image/{paper}','GalleryController@paper_wise_list');
Route::get('/Loged_Out','ImageController@adminlogOut');

//notice

Route::get('/admin/notice','PostController@addNotice');
Route::post('/admin/save/notice', 'PostController@noticeSave');

Route::get('/admin/all/notice','PostController@noticeList');
Route::get('/admin/delete/notice/{id}','PostController@noticeDelete');

//Post user
Route::get('/admin/all/post-users','PostController@allPostUser');
Route::get('/admin/post-users','PostController@createPostUser');
Route::post('/admin/save/post-users', 'PostController@savePostUser');
Route::get('/admin/delete/post-users/{id}', 'PostController@deletePostUser');
Route::get('/admin/approve/post/{id}', 'PostController@approvePost');
Route::get('/admin/deactive/post/{id}', 'PostController@deactivePost');
//Youtube
Route::get('/admin/all/youtube','PostController@allYoutube');
Route::get('/admin/add/youtube','PostController@addYoutubeLink');
Route::get('/admin/active/youtube/{id}','PostController@activateYoutubelink');
Route::post('/admin/save/youtube','PostController@youtubeSave');
Route::get('/admin/delete/youtube/{id}','GalleryController@youtubeDelete');
//Ip Address
Route::get('/admin/Ipaddress/delete/{id}','GalleryController@ipAdressDelete');
Route::get('/admin/Ipaddress','GalleryController@allIpAddress');

//Change password
Route::get('/admin/change/password','CredentialController@chnagePasswordForm');
Route::post('/admin/change/password/save','CredentialController@chnagePassword');

//Ratings

Route::get('/admin/manage/ratings','RatingController@manageRatings');
Route::get('/admin/change/rating/{id}','RatingController@changeRating');

 });




Auth::routes();

//Route::get('/home', 'HomeController@index')->name('home');

//
