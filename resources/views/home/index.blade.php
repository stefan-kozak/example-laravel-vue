@extends('layouts.app')

@section('content')
    @include('home.partials.example')
@endsection

@push('scripts')
    @vite(['resources/js/home.js'])
@endpush
