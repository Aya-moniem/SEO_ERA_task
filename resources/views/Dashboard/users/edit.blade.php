@extends('layouts.master')
@section("content")
@section("title","Update user")
@section("breadcrumb","user / update")
<div class="container">

    <form  action="{{route('users.update',$user->id)}}" method="POST" >
        @csrf
        @method('PUT')
         @include('Dashboard.users._form',['button_label' => "Update"])
        
      </form> 
</div>
@endsection