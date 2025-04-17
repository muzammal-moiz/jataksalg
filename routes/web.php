<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\user\productcontroller;
use App\Http\Controllers\user\campaignscontroller;
use App\Http\Controllers\user\bannercontroller;
use App\Http\Controllers\user\logocontroller;
use App\Http\Controllers\user\aboutcontroller;
use App\Http\Controllers\user\klogtcontroller;
use App\Http\Controllers\user\enklecontroller;
use App\Http\Controllers\user\testimonailscontroller;
use App\Http\Controllers\user\optimercontroller;
use App\Http\Controllers\user\funktionercontroller;
use App\Http\Controllers\user\contactcontroller;
use App\Http\Controllers\user\functioncontroller;
use App\Http\Controllers\user\pricingcontroller;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/index', function () {
    return view('website.index');
});

Route::get('/calender-dashboard', function () {
    return view('website.calender-dashboard');
});

Route::get('/about', function () {
    return view('website.about');
});

Route::get('/client-case', function () {
    return view('website.client-case');
});

Route::get('/comment-sales', function () {
    return view('website.comment-sales');
});

Route::get('/contact', function () {
    return view('website.contact');
});

Route::get('/faqs', function () {
    return view('website.faqs');
});


Route::get('/function', function () {
    return view('website.function');
});

Route::get('/Inspiration-Ideas', function () {
    return view('website.Inspiration-Ideas');
});

Route::get('/live-sales', function () {
    return view('website.live-sales');
});

Route::get('/login', function () {
    return view('website.login');
});

Route::get('/pricing', function () {
    return view('website.pricing');
});

Route::get('/register', function () {
    return view('website.register');
});

Route::get('/terms', function () {
    return view('website.terms');
});

/***************** en/website *****************/
Route::get('/en-index', function () {
    return view('en.website.index');
});

Route::get('/en-calender-dashboard', function () {
    return view('en.website.calender-dashboard');
});

Route::get('/en-about', function () {
    return view('en.website.about');
});

Route::get('/en-client-case', function () {
    return view('en.website.client-case');
});

Route::get('/en-comment-sales', function () {
    return view('en.website.comment-sales');
});

Route::get('/en-contact', function () {
    return view('en.website.contact');
});

Route::get('/en-faqs', function () {
    return view('en.website.faqs');
});


Route::get('/en-function', function () {
    return view('en.website.function');
});

Route::get('/en-Inspiration-Ideas', function () {
    return view('en.websit.Inspiration-Ideas');
});

Route::get('/en-live-sales', function () {
    return view('en.website.live-sales');
});

Route::get('/en-login', function () {
    return view('en.website.login');
});

Route::get('/en-pricing', function () {
    return view('en.website.pricing');
});

Route::get('/en-register', function () {
    return view('en.website.register');
});

/***************** user *****************/
Route::get('admin', function () {
    return view('users.index');
});

Route::get('/calender', function () {
    return view('users.calender');
});

Route::get('/sidebar', function () {
    return view('users.sidebar');
});

Route::get('/post-templates', function () {
    return view('users.post-templates');
});

Route::get('/post-details', function () {
    return view('users.post-details');
});

//product
Route::match(['get', 'post'],'/add-product-info',[productcontroller::class,'addproductinfo']);
Route::match(['get', 'post'],'/product-catalog',[productcontroller::class,'product_catalog']);
Route::match(['get', 'post'],'/insertproductinfo',[productcontroller::class,'insertproductinfo']);
Route::match(['get', 'post'],'/deleteproduct/{id}',[productcontroller::class,'deleteproduct']);
Route::match(['get', 'post'],'/update_product/{id}',[productcontroller::class,'updateproducts']);
Route::match(['get', 'post'],'/updateproductinfo',[productcontroller::class,'updateproductinfo']);

//campagins
Route::match(['get', 'post'],'/insertcampaign',[campaignscontroller::class,'insertcampaign']);
Route::match(['get', 'post'],'/campaigns',[campaignscontroller::class,'campaigns']);
Route::match(['get', 'post'],'/Create-Campaign',[campaignscontroller::class,'Create_Campaign']);
Route::match(['get', 'post'],'/delete_campaign/{id}',[campaignscontroller::class,'delete_campaign']);
Route::match(['get', 'post'],'/update_campaign/{id}',[campaignscontroller::class,'update_campaign']);
Route::match(['get', 'post'],'/updatecampaign',[campaignscontroller::class,'updatecampaign']);
Route::match(['get', 'post'],'/insertdata',[campaignscontroller::class,'insertdata']);


//Banner
Route::match(['get', 'post'],'/banner',[bannercontroller::class,'banners']);
Route::match(['get', 'post'],'/add_banner',[bannercontroller::class,'add_banners']);
Route::match(['get', 'post'],'/insert_banner',[bannercontroller::class,'insert_banners']);
Route::match(['get', 'post'],'/update_banner/{id}',[bannercontroller::class,'update_banner']);
Route::match(['get', 'post'],'/updatebanner',[bannercontroller::class,'updatebanner']);
Route::match(['get', 'post'],'/delete_banner/{id}',[bannercontroller::class,'delete_banner']);
//logo
Route::match(['get', 'post'],'/logo',[logocontroller::class,'logos']);
Route::match(['get', 'post'], '/update_logo', [logocontroller::class, 'update_logos']);
//About
Route::match(['get', 'post'], '/aboutss', [aboutcontroller::class, 'about']);
Route::match(['get', 'post'], '/update_aboutss/{id}', [aboutcontroller::class, 'update_about']);
Route::match(['get', 'post'], '/updateabout', [aboutcontroller::class, 'updateabout']);
//klogt
Route::match(['get', 'post'], '/klogt', [klogtcontroller::class, 'klogt']);
Route::match(['get', 'post'], '/update_klogt/{id}', [klogtcontroller::class, 'update_klogt']);
Route::match(['get', 'post'], '/updateklogt', [klogtcontroller::class, 'updateklogt']);
//enkle
Route::match(['get', 'post'], '/enkle', [enklecontroller::class, 'enkle']);
Route::match(['get', 'post'], '/add_enkle', [enklecontroller::class, 'add_enkle']);
Route::match(['get', 'post'], '/insert_enkle', [enklecontroller::class, 'insert_enkle']);
Route::match(['get', 'post'], '/update_enkle/{id}', [enklecontroller::class, 'update_enkle']);
Route::match(['get', 'post'], '/updateenkle', [enklecontroller::class, 'updateenkle']);
Route::match(['get', 'post'], '/delete_enkle/{id}', [enklecontroller::class, 'delete_enkle']);
//testimonails
Route::match(['get', 'post'], '/testimonails', [testimonailscontroller::class, 'testimonails']);
Route::match(['get', 'post'], '/add_testimonails', [testimonailscontroller::class, 'add_testimonails']);
Route::match(['get', 'post'], '/insert_testimonails', [testimonailscontroller::class, 'insert_testimonails']);
Route::match(['get', 'post'], '/update_testimonails/{id}', [testimonailscontroller::class, 'update_testimonails']);
Route::match(['get', 'post'], '/updatetestimonails', [testimonailscontroller::class, 'updatetestimonails']);
Route::match(['get', 'post'], '/delete_testimonails/{id}', [testimonailscontroller::class, 'delete_testimonails']);
//OPTIMER  
Route::match(['get', 'post'], '/optimer', [optimercontroller::class, 'optimer']);
Route::match(['get', 'post'], '/update_optimer/{id}', [optimercontroller::class, 'update_optimer']);
Route::match(['get', 'post'], '/updateoptimer', [optimercontroller::class, 'updateoptimer']);
//funktioner
Route::match(['get', 'post'], '/funktioner', [funktionercontroller::class, 'funktioner']);
Route::match(['get', 'post'], '/update_funktioner/{id}', [funktionercontroller::class, 'update_funktioner']);
Route::match(['get', 'post'], '/updatefunktioner', [funktionercontroller::class, 'updatefunktioner']);
//funktionerfart
Route::match(['get', 'post'], '/funktionerpart', [funktionercontroller::class, 'funktionerpart']);
Route::match(['get', 'post'], '/add_funktionerfart', [funktionercontroller::class, 'add_funktionerfart']);
Route::match(['get', 'post'], '/insert_funktionerfart', [funktionercontroller::class, 'insert_funktionerfart']);
Route::match(['get', 'post'], '/update_funktionerpart/{id}', [funktionercontroller::class, 'update_funktionerpart']);
Route::match(['get', 'post'], '/updatefunktionerfart', [funktionercontroller::class, 'updatefunktionerfart']);

//contact
Route::match(['get', 'post'], '/contactchange', [contactcontroller::class, 'contact']);
Route::match(['get', 'post'], '/update_contact/{id}', [contactcontroller::class, 'update_contact']);
Route::match(['get', 'post'], '/updatecontact', [contactcontroller::class, 'updatecontact']);
///functionchange
Route::match(['get', 'post'], '/functionchange', [functioncontroller::class, 'functionchange']);
Route::match(['get', 'post'], '/add_function', [functioncontroller::class, 'add_function']);
Route::match(['get', 'post'], '/insert_function', [functioncontroller::class, 'insert_function']);
Route::match(['get', 'post'], '/update_function/{id}', [functioncontroller::class, 'update_function']);
Route::match(['get', 'post'], '/updatefunction', [functioncontroller::class, 'updatefunction']);
Route::match(['get', 'post'], '/delete_function/{id}', [functioncontroller::class, 'delete_function']);
//pricingcontroller
Route::match(['get', 'post'], '/pricingchange', [pricingcontroller::class, 'pricing']);
Route::match(['get', 'post'], '/add_pricing', [pricingcontroller::class, 'add_pricing']);
Route::match(['get', 'post'], '/insert_pricing', [pricingcontroller::class, 'insert_pricing']);
Route::match(['get', 'post'], '/update_pricing/{id}', [pricingcontroller::class, 'update_pricing']);
Route::match(['get', 'post'], '/delete_pricing/{id}', [pricingcontroller::class, 'delete_pricing']);
Route::match(['get', 'post'], '/updatepricing', [pricingcontroller::class, 'updatepricing']);


Route::get('/order', function () {
    return view('users.order');
});

Route::get('/Reply-Templates', function () {
    return view('users.Reply-Templates');
});

Route::get('/page-setting', function () {
    return view('users.page-setting');
});

Route::get('/Account-Settings', function () {
    return view('users.Account-Settings');
});

Route::get('/Video-Guides', function () {
    return view('users.Video-Guides');
});

Route::get('/help-center', function () {
    return view('users.help-center');
});


/***************** en/user *****************/
Route::get('/enuser', function () {
    return view('en.users.index');
});

Route::get('/enAccount-Settings', function () {
    return view('en.users.Account-Settings');
});

Route::get('/encalender', function () {
    return view('en.users.calender');
});
Route::get('/enadd-product-info', function () {
    return view('en.users.add-product-info');
});

Route::get('/encampaigns', function () {
    return view('en.users.campaigns');
});

Route::get('/enCreate-Campaign', function () {
    return view('en.users.Create-Campaign');
});

Route::get('/enhelp-center', function () {
    return view('en.users.help-center');
});

Route::get('/enorder', function () {
    return view('en.users.order');
});

Route::get('/enpage-setting', function () {
    return view('en.users.page-setting');
});

Route::get('/enpost-details', function () {
    return view('en.users.post-details');
});

Route::get('/enpost-templates', function () {
    return view('en.users.post-templates');
});

Route::get('/enproduct-catalog', function () {
    return view('en.users.product-catalog');
});

Route::get('/enReply-Templates', function () {
    return view('en.users.Reply-Templates');
});

Route::get('/enVideo-Guides', function () {
    return view('en.users.Video-Guides');
});