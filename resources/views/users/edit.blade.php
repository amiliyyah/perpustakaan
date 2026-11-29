@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-lg bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Edit User</h1>
    @include('users._form')
</div>
@endsection