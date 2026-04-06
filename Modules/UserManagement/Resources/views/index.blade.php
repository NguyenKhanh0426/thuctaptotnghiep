@extends('usermanagement::layouts.master')

@section('content')
    <h2>Danh sách User</h2>

@foreach($users as $user)
    <p>{{ $user->first_name }} - {{ $user->last_name }}</p>
@endforeach

