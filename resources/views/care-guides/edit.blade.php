@extends('layouts.app')

@section('title', 'Edit Care Guide')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Care Guide</h1>
        <p class="text-gray-500 mb-6">Plant: {{ $careGuide->plant->name }}</p>
        @include('care-guides.partials.form', [
            'action' => route('care-guides.update', $careGuide),
            'method' => 'PUT',
            'careGuide' => $careGuide,
            'plant' => $careGuide->plant,
        ])
    </div>
</div>
@endsection
