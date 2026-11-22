@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/scholars.css') }}">
@endpush

@section('sidebar')
    @include('scholars.partials.sidebar')
@endsection

@push('scripts')
    <script src="{{ asset('js/scholars.js') }}" defer></script>
@endpush