@extends('layouts.app')

@section('title', 'Create Care Guide')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Create Care Guide</h1>
        <p class="text-gray-500 mb-6">Plant: {{ $plant->name }}</p>
        @include('care-guides.partials.form', [
            'action' => route('care-guides.store', $plant),
            'method' => 'POST',
            'careGuide' => null,
            'plant' => $plant,
        ])
    </div>
</div>
@endsection
