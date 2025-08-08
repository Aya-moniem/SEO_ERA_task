@extends('layouts.master')
@section("title","Post")
@section("breadcrumb","post / show")
@section("content")
<div class="container">
    <div class="card" >
        <div class="card-header">
    <h5 class="card-title"><strong>Title: </strong>{{$post->title}}</h5>
        </div>
  <div class="card-body">
    <p class="card-text"><strong>Description: </strong>{{$post->description}}</p>
    <a href="{{route('users.show',$post->user_id)}}" class="card-link"><strong>Author: </strong>{{$post->user->username}}</a>
  </div>
</div>
</div>
@endsection