@extends('layouts.app')

@section('content')
<div class="container mx-auto py-12 px-4 max-w-2xl">
    <a href="{{ route('plans.index') }}" class="text-green-600 hover:underline mb-4 inline-block">&larr; Back to Plans</a>
    
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-2">{{ $plan->name }}</h1>
        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full mb-6">
            {{ $plan->duration_days }} Days Program
        </span>
        
        <div class="prose max-w-none text-gray-700 mb-8">
            <h3 class="text-lg font-bold text-gray-800 mb-2">Plan Description</h3>
            <p>{{ $plan->description }}</p>
        </div>
        
        <div class="border-t pt-6 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Price</p>
                <p class="text-3xl font-black text-gray-900">RM {{ number_format($plan->price, 2) }}</p>
            </div>
            <button class="bg-green-600 hover:bg-green-700 text-white text-lg font-bold px-8 py-3 rounded-xl shadow-md transition">
                Subscribe Now
            </button>
        </div>
    </div>
</div>
@endsection
