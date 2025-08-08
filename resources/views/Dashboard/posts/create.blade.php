@extends('layouts.master')

@section("title","Create Post")
@section("breadcrumb","post / create")
@section("content")
<div class="container">

    <form  action="{{route('posts.store')}}" method="POST" >
        @csrf
         @include('Dashboard.posts._form')
        
      </form> 
</div>
@endsection