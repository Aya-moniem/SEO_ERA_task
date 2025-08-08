@extends('layouts.master')
@section("content")
@section("title","Update Post")
@section("breadcrumb","post / update")
<div class="container">

    <form  action="{{route('posts.update',$post->id)}}" method="POST" >
        @csrf
        @method('PUT')
         @include('Dashboard.posts._form',['button_label' => "Update"])
        
      </form> 
</div>
@endsection