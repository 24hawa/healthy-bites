@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Healthy Bites Subscription Plans</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $plan)
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200 flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $plan->name }}</h2>
                    <p class="text-sm text-gray-500 mb-4">Duration: {{ $plan->duration_days }} Days</p>
                    <p class="text-gray-600 line-clamp-3">{{ $plan->description }}</p>
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <span class="text-2xl font-extrabold text-green-600">RM {{ number_format($plan->price, 2) }}</span>
                    <a href="{{ route('plans.show', $plan->id) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition">
                        View Details
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
