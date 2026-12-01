<?php
use Illuminate\Support\Facades\Route;
use App\Models\LandingPage;
use App\Models\ServicePage;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceAdminController;
use App\Support\LegacyInjector;

Route::get('/',fn()=>response(LegacyInjector::renderLegacy('index'),200,['Content-Type'=>'text/html; charset=UTF-8']));
Route::get('/index.html',fn()=>redirect('/',301));
foreach (['about-us','areas-covered','contact','cookie-policy','disclaimer','faq','privacy-policy','services','terms-and-conditions'] as $name){Route::get('/'.$name.'.html',fn()=>response(LegacyInjector::renderLegacy($name),200,['Content-Type'=>'text/html; charset=UTF-8']));}

// Legacy /lp/ URLs now redirect to the clean, per-location URL.
Route::get('/lp/{slug}',fn(string $slug)=>redirect('/'.$slug.'.html',301))->where('slug','[a-z0-9-]+');

Route::get('/service/{slug}',[ServiceController::class,'show'])->where('slug','[a-z0-9-]+');
Route::get('/sitemap.xml',function(){
 $base=rtrim(config('app.url'),' /');
 $paths=['/','/services.html','/areas-covered.html','/about-us.html','/contact.html','/faq.html','/privacy-policy.html','/terms-and-conditions.html','/cookie-policy.html','/disclaimer.html'];
 try{
  foreach(LandingPage::where('is_active',true)->pluck('slug') as $slug)$paths[]='/'.$slug.'.html';
  foreach(ServicePage::where('is_active',true)->where('indexable',true)->pluck('slug') as $slug)$paths[]='/service/'.$slug;
 }catch(\Throwable $e){}
 $xml='<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
 foreach($paths as $p)$xml.='<url><loc>'.htmlspecialchars($base.$p,ENT_XML1).'</loc></url>';
 return response($xml.'</urlset>',200,['Content-Type'=>'application/xml; charset=UTF-8']);
});

Route::get('/admin/login',[AdminController::class,'loginForm']);
Route::post('/admin/login',[AdminController::class,'login']);
Route::post('/admin/logout',[AdminController::class,'logout']);
Route::get('/admin/landing-pages',[AdminController::class,'index']);
Route::get('/admin/landing-pages/create',[AdminController::class,'create']);
Route::get('/admin/landing-pages/{page}/edit',[AdminController::class,'edit']);
Route::post('/admin/landing-pages',[AdminController::class,'save']);
Route::put('/admin/landing-pages/{page}',[AdminController::class,'save']);

Route::get('/admin/services',[ServiceAdminController::class,'index']);
Route::get('/admin/services/create',[ServiceAdminController::class,'create']);
Route::get('/admin/services/{service}/edit',[ServiceAdminController::class,'edit']);
Route::post('/admin/services',[ServiceAdminController::class,'save']);
Route::put('/admin/services/{service}',[ServiceAdminController::class,'save']);

// Clean per-location URLs, served from landing_pages (no static area pages).
Route::get('/{slug}.html',function(string $slug){
  $page=LandingPage::where('slug',$slug)->where('is_active',true)->first();
  if($page){
   $services=ServicePage::where('is_active',true)->orderBy('sort_order')->orderBy('id')->get();
   return response()->view('landing.show',compact('page','services'))->header('X-Robots-Tag',$page->indexable?'index, follow':'noindex, follow');
  }
  if(file_exists(resource_path('views/legacy/'.$slug.'.html'))){
   return response(LegacyInjector::renderLegacy($slug),200,['Content-Type'=>'text/html; charset=UTF-8']);
  }
  abort(404);
})->where('slug','[a-z0-9-]+');