@extends('layouts.master')
@section("title", "user")
@section("breadcrumb", "user / show")
@section("content")
    <div class="container">
        <div class="card" style="width: 18rem;">
            <div class="card-header">
                <h5 class="card-title"><strong>Name: </strong>{{$user->username}}</h5>
            </div>
            <div class="card-body">
                <p class="card-text"><strong>Contact Number: </strong>{{$user->mobile}}</p>

                @if ( $user->posts()->count() >0)
                <p class="card-text"><strong>Total Posts: </strong>
                     {{ $user->posts()->count() }}
                </p>
                @endif
                
            </div>
        </div>
    </div>
@endsection