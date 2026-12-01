@extends('admin.layout')
@section('title','Services · No More Flats Admin')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap">
  <div><h1>Services</h1><p class="muted">Manage the service cards, detail pages and images.</p></div>
  <a class="btn" href="/admin/services/create">+ Add service</a>
</div>
<div class="cards">
  <div class="card">Services<strong>{{ $services->count() }}</strong></div>
  <div class="card">Live<strong>{{ $services->where('is_active',true)->count() }}</strong></div>
  <div class="card">Indexable<strong>{{ $services->where('indexable',true)->count() }}</strong></div>
</div>
<div class="panel table-wrap">
  <table>
    <thead><tr><th>Service</th><th>URL / Preview</th><th>Live</th><th>Indexable</th><th>Manage</th></tr></thead>
    <tbody>
      @forelse($services as $s)
      <tr>
        <td><strong>{{ $s->icon }} {{ $s->title }}</strong></td>
        <td><a target="_blank" rel="noopener" href="/service/{{ $s->slug }}">/service/{{ $s->slug }} ↗</a></td>
        <td><span class="tag {{ $s->is_active?'on':'' }}">{{ $s->is_active?'Live':'Draft' }}</span></td>
        <td><span class="tag {{ $s->indexable?'on':'' }}">{{ $s->indexable?'Yes':'No' }}</span></td>
        <td><a href="/admin/services/{{ $s->id }}/edit">Edit</a></td>
      </tr>
      @empty
      <tr><td colspan="5">No services yet. Add one or run <code>php artisan db:seed</code>.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
