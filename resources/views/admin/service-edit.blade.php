@extends('admin.layout')
@section('title',($service->exists?'Edit':'Create').' service')
@section('content')
<p><a href="/admin/services">← Back to services</a></p>
<h1>{{ $service->exists?'Edit':'Create' }} service</h1>
@if(isset($errors) && $errors->any())<div class="errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="panel">
  <form method="post" enctype="multipart/form-data" action="{{ $service->exists?'/admin/services/'.$service->id:'/admin/services' }}">
    @csrf @if($service->exists)@method('PUT')@endif
    <div class="form-grid">
      @foreach(['title'=>'Service title','slug'=>'URL slug','sort_order'=>'Order','image_alt'=>'Image alt text','meta_title'=>'SEO title','meta_description'=>'SEO description'] as $field=>$label)
      <label class="field">{{ $label }}<input name="{{ $field }}" value="{{ old($field,$service->$field) }}"></label>
      @endforeach
      <label class="field full">Or upload a photo (jpg, png, webp)<input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"></label>
      <label class="field full">Short description (card text)<textarea name="short_description" rows="3">{{ old('short_description',$service->short_description) }}</textarea></label>
      <label class="field full">Full details (detail page)<textarea name="details" rows="10">{{ old('details',$service->details) }}</textarea></label>
      <div class="full">
        <label><input type="checkbox" name="is_active" value="1" {{ old('is_active',$service->exists?$service->is_active:true)?'checked':'' }}> Service live</label>
        <p><label><input type="checkbox" name="indexable" value="1" {{ old('indexable',$service->exists?$service->indexable:true)?'checked':'' }}> Allow search indexing</label></p>
      </div>
    </div>
    <p><button class="btn" type="submit">Save service</button></p>
  </form>
</div>
@endsection
