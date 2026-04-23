@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen bg-slate-100">
    <div class="bg-white p-8 rounded shadow text-center max-w-lg w-full">
        <h2 class="text-3xl font-bold mb-2">Marilyn A. Butil</h2>
        <p class="mb-4 text-lg">BSIT 3-G</p>
    <a href="{{ route('notes.home') }}" class="bg-blue-600 text-white px-4 py-2 rounded font-semibold hover:bg-blue-700 transition">Back</a>
    </div>
</div>
@endsection