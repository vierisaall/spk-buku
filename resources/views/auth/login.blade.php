@extends('layouts.app')
@section('title', 'Login — PustakaSAW')
@section('content')
<div class="max-w-md mx-auto px-6 py-16">
    <div class="bg-white border border-stone-200 p-8 space-y-6">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-[#b07d48]">Akses Sistem</span>
            <h1 class="text-2xl font-extrabold text-stone-900 mt-1">Masuk ke PustakaSAW</h1>
        </div>
        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 text-xs">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold mb-1">Email</label>
                <input type="email" name="email" required class="w-full bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            </div>
            <div>
                <label class="block font-bold mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            </div>
            <button type="submit" class="w-full bg-[#1b4332] text-white font-bold uppercase py-3 cursor-pointer">Masuk</button>
        </form>
    </div>
</div>
@endsection