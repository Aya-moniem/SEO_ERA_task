@extends('layouts.master')

@section("title","Users List")
@section("breadcrumb","Users")

@section("content")

<div class="container">
@if(session('success'))
<div class="alert alert-success text-center alert-dismissible fade show"> {{session('success')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

    <a class="btn btn-primary mb-3"  href="{{route('users.create')}}">Add New user</a>
    <table class="table">
        <thead>
            <tr>
                <td>Id</td>
                <td>name</td>
                <td>email</td>
                <td>phone</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{$user->id}}</td>
                <td>{{$user->username}}</td>
                <td>{{$user->email}}</td>
                <td> {{$user->mobile }}</td>
                <td>
                    <div class="d-flex">
                        <a  class="btn btn-outline-primary mx-2" href="{{route('users.edit',$user->id)}}"> Edit</a>
                        <a  class="btn btn-outline-warning mx-2" href="{{route('users.show',$user->id)}}"> Show</a>

                        <form method="POST" action="{{route('users.destroy',$user->id)}}">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </div>
                    
                    
                    
                </td>
            </tr>
            @empty
            <tr>
                <td class="alert alert-danger text-center" colspan="4"> no data found!</td>
            </tr>
    @endforelse
        </tbody>
    </table>
    <div >
        {{$users->links("pagination::bootstrap-5")}}
    </div>
</div>





@endsection