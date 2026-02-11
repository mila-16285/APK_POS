@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<h4>Tambah User</h4>

<form action=""
      method="POST">
      enctype="multipart/form-data">
@include('users._form')
</form>
@endsection
