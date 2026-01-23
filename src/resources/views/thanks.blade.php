@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
    <div class="thanks-content">
        <h1 class="thanks-title">お問い合わせありがとうございました。</h1>
        <a href="{{ url('/') }}" class="thanks-link">TOP</a>
    </div>
@endsection