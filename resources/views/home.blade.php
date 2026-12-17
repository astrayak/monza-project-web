@extends('layouts.site')

@section('content')
    @include('partials.hero')
    @if(setting_on('show_marquee', true))
        @include('partials.marquee')
    @endif
    @if(setting_on('show_about', true))
        @include('partials.about')
    @endif
    @if(setting_on('show_services', true))
        @include('partials.services')
    @endif
    @if(setting_on('show_projects', true))
        @include('partials.projects')
    @endif
    @if(setting_on('show_process', true))
        @include('partials.process')
    @endif
    @if(setting_on('show_testimonials', true))
        @include('partials.testimonials')
    @endif
    @if(setting_on('show_contact', true))
        @include('partials.contact')
    @endif
    @if(setting_on('show_cta', true))
        @include('partials.cta')
    @endif
@endsection
