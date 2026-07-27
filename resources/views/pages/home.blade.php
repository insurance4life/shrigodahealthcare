@extends('layouts.app')

@section('title', 'Shrigoda Healthcare - Precision. Care. Trust.')

@section('content')
  @include('sections.hero')
  @include('sections.stats-bar')
  @include('sections.services')
  @include('sections.why-us')
  @include('sections.doctors')
  @include('sections.appointment')
  @include('sections.testimonials')
  @include('sections.partners')
  @include('sections.blog')
  @include('sections.contact')
@endsection