@extends('layouts.app')

@section('title', 'Privacy Policy - Shrigoda Healthcare')

@push('styles')
  @include('partials.legal-styles')
@endpush

@section('content')
  @include('sections.privacy-policy')
@endsection