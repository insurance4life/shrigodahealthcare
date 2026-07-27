@extends('layouts.app')

@section('title', 'Refund & Cancellation Policy - Shrigoda Healthcare')

@push('styles')
  @include('partials.legal-styles')
@endpush

@section('content')
  @include('sections.refund-and-cancellation-policy')
@endsection
