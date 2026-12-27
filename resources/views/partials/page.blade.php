@extends('layouts.app')

@section('title', trim($__env->yieldContent('heading')) . ' - NABTATY')

@section('content')
<div class="container mx-auto px-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">@yield('heading')</h1>
    @yield('nav')
    @yield('body')
</div>
@endsection
