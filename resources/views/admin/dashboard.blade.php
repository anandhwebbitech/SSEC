@extends('admin.app')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<div class="container-fluid">
  <h2 class="mb-4">Dashboard</h2>

  <div class="row g-3">

    <div class="col-md-3">
      <div class="card-box">
        <div class="small text-muted">Total News </div><br>
        <div class="h4 fw-bold">{{ $metrics['news_count'] }}</div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card-box">
        <div class="small text-muted">Total Blog's </div><br>
        <div class="h4 fw-bold">{{ $metrics['blog_count'] }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box">
        <div class="small text-muted">Total Popup </div><br>
        <div class="h4 fw-bold">{{ $metrics['popup_count'] }}</div>
      </div>
    </div>
    

  </div>

</div>

@endsection


@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

