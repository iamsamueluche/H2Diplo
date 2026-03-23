@extends('layouts.master')

@section('content')
<div class="page-content">
    
    <div class="header">
        <h2>
            <strong class="m-10">Speakers</strong> 
            <a href="{{url('eventspeakers/create')}}" class="btn btn-dark btn-square m-b-0">New</a>
        </h2>
        <div class="breadcrumb-wrapper">
            <ol class="breadcrumb">
                <li><a href="dashboard.html">Digital Nigeria {{ date('Y') }}</a></li>
                <li class="active">Speakers</li>
            </ol>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Name</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th style="width: 150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($speakers as $speaker)
                        <tr>
                            <td>{{ $speaker->name }}</td>
                            <td>{{ $speaker->title }}</td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;" title="{{ $speaker->description }}">
                                    {{ Str::limit($speaker->description, 60) }}
                                </div>
                            </td>
                            <td>
                                @if($speaker->image)
                                    <img src="{{ asset($speaker->image) }}" alt="{{ $speaker->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('eventspeakers.edit', $speaker) }}" class="btn btn-sm btn-info" style="display: inline-block; margin-right: 3px;">Edit</a>
                                <form action="{{ route('eventspeakers.destroy', $speaker) }}" method="POST" onsubmit="return confirm('Delete this speaker?');" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No speakers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
