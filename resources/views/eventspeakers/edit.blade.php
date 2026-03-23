@extends('layouts.master')

@section('content')
    <div class="page-content">
        <div class="header">
            <h2>
                <strong>
                    <a href="{{ route('eventspeakers.index') }}" class="btn btn-primary btn-square m-b-0">Back</a>
                    Speaker - edit
                </strong>
            </h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li><a href="javascript:void(0)">Digital Nigeria {{ date('Y') }}</a></li>
                    <li class="active">Speakers</li>
                </ol>
            </div>
        </div>

        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row m-5">
            {!! Form::model($speaker, [
                    'route'     => ['eventspeakers.update', $speaker->id],
                    'method'    => 'PATCH',
                    'files'     => true
                ]) 
            !!}
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-6">
                        <div class="form-group">
                            <strong>Name:</strong>
                            {!! Form::text('name', null, [
                                    'placeholder' => 'Name',
                                    'class'       => 'form-control',
                                    'required'
                                ]) 
                            !!}
                        </div>
                    </div>
        
                    <div class="col-xs-12 col-sm-12 col-md-6">
                        <div class="form-group">
                            <strong>Title:</strong>
                            {!! Form::text('title', null, [
                                    'placeholder' => 'Title',
                                    'class'       => 'form-control',
                                    'required'
                                ]) 
                            !!}
                        </div>
                    </div>
        
                    <div class="col-xs-12 col-sm-12 col-md-6">
                        <div class="form-group">
                            <strong>Description:</strong>
                            {!! Form::textarea('description', null, [
                                    'placeholder' => 'Description',
                                    'class'       => 'form-control',
                                    'rows'        => 4,
                                    'required'
                                ]) 
                            !!}
                        </div>
                    </div>
        
                    <div class="col-xs-12 col-sm-12 col-md-6">
                        <div class="form-group">
                            <strong>Image:</strong>
                            {!! Form::file('image', ['class' => 'form-control']) !!}
                            @if($speaker->image)
                                <div class="mt-2">
                                    <img src="{{ asset($speaker->image) }}" 
                                         alt="{{ $speaker->name }}" 
                                         class="img-thumbnail" 
                                         style="max-height: 120px;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-6 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Update Speaker
                    </button>
                </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
