@extends('layouts.app')

@section('title', 'Disclaimer - Shrigoda Healthcare')

@push('styles')
  @include('partials.legal-styles')
@endpush

@section('content')
  @include('sections.disclaimer')
@endsection
