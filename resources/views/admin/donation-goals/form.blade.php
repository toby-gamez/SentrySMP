@extends('layouts.admin')
@section('title', $goal->exists ? 'Edit Donation Goal' : 'New Donation Goal')
@section('back_url', route('admin.donation-goals.index'))
@section('content')
@php
    $local = fn ($date) => $date?->timezone(config('shop.timezone'))->format('Y-m-d\TH:i');
@endphp
<div class="admin-form-card" style="max-width:500px;">
    <form method="POST" action="{{ $goal->exists ? route('admin.donation-goals.update', $goal) : route('admin.donation-goals.store') }}">
        @csrf
        @if($goal->exists) @method('PUT') @endif

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" maxlength="100" required value="{{ old('title', $goal->title ?? 'Donation Goal') }}">
        </div>
        <div class="form-group">
            <label>Target (€)</label>
            <input type="number" name="target_amount" class="form-control" min="1" step="0.01" required value="{{ old('target_amount', $goal->target_amount) }}">
        </div>
        <div class="form-group">
            <label>Starts ({{ config('shop.timezone') }})</label>
            <input type="datetime-local" name="starts_at" class="form-control" required value="{{ old('starts_at', $local($goal->starts_at ?? now())) }}">
        </div>
        <div class="form-group">
            <label>Ends ({{ config('shop.timezone') }})</label>
            <input type="datetime-local" name="ends_at" class="form-control" required value="{{ old('ends_at', $local($goal->ends_at)) }}">
        </div>
        <div class="form-group">
            <label>Reward commands (one per line)</label>
            <textarea name="command_text" class="form-control" rows="4" maxlength="2000" required>{{ old('command_text', $goal->command_text) }}</textarea>
            <p style="color:#888;font-size:12px;margin:8px 0 0;">Queued once when the goal is reached. A reached goal never fires again, even if you edit it.</p>
        </div>
        <div style="margin-top:20px;">
            <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-save"></i> Save</button>
        </div>
    </form>
</div>
@endsection
