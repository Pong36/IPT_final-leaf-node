@extends('layouts.app')

@section('title', 'Edit Plant')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit {{ $plant->name }}</h1>
        @include('plants.partials.form', [
            'action' => route('plants.update', $plant),
            'method' => 'PUT',
            'plant' => $plant,
            'buttonLabel' => 'Save Changes',
        ])
    </div>
</div>
@endsection
