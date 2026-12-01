<?php
namespace App\Http\Controllers;
use App\Models\LandingPage;
use App\Models\ServicePage;
use Illuminate\Http\Request;
class LandingController {
 public function show(Request $request,string $slug){
  $page=LandingPage::where('slug',$slug)->where('is_active',true)->firstOrFail();
  $services=ServicePage::where('is_active',true)->orderBy('sort_order')->orderBy('id')->get();
  return response()->view('landing.show',compact('page','services'))->header('X-Robots-Tag',$page->indexable?'index, follow':'noindex, follow');
 }
}
