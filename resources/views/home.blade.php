@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
@endsection
