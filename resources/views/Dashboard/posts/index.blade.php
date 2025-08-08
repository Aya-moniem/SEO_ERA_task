@extends('layouts.master')

@section("title","Posts List")
@section("breadcrumb","posts")

@section("content")

<div class="container">
@if(session('success'))
<div class="alert alert-success text-center alert-dismissible fade show"> {{session('success')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

    <a class="btn btn-primary mb-3"  href="{{route('posts.create')}}">Add New post</a>
    <table class="table text-center">
        <thead>
            <tr >
                <td>#</td>
                <td>Title</td>
                <td>Description</td>
                <td>Auther</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$post->title}}</td>
                <td> {{Str::limit($post->description,40) }}</td>
                <td>{{$post->user->username ?? ""}}</td>
                <td>
                    <div class="d-flex justify-content-center">
                        <a  class="btn btn-outline-primary mx-2" href="{{route('posts.edit',$post->id)}}"> Edit</a>
                        <a  class="btn btn-outline-warning mx-2" href="{{route('posts.show',$post->id)}}"> Show</a>

                        <form method="POST" action="{{route('posts.destroy',$post->id)}}">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </div>
                    
                    
                    
                </td>
            </tr>
            @empty
            <tr>
                <td class="alert alert-danger text-center" colspan="5"> No data found!</td>
            </tr>
    @endforelse
        </tbody>
    </table>
    <div >
        {{$posts->links("pagination::bootstrap-5")}}
    </div>
</div>





@endsection