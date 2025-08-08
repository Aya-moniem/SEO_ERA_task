@extends('layouts.master')

@section("title","Create User")
@section("breadcrumb","User / create")
@section("content")
<div class="container">

    <form  action="{{route('users.store')}}" method="POST" >
        @csrf
         @include('Dashboard.users._form')
        
      </form> 
</div>
@endsection