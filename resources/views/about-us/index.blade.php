@extends('layouts.app')

@section('content')
    @include('about-us.partials.example')
@endsection

@push('scripts')
    @vite(['resources/js/about-us.js'])
@endpush
