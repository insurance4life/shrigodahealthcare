@extends('layouts.app')

@section('title', 'Terms & Conditions - Shrigoda Healthcare')

@push('styles')
  @include('partials.legal-styles')
@endpush

@section('content')
  @include('sections.terms-and-conditions')
@endsection
