@extends('layouts.admin')
@section('title', 'Donation Goals')
@section('content')
<p><a href="{{ route('admin.donation-goals.create') }}" class="btn-admin btn-admin-primary"><i class="bi bi-plus-lg"></i> New goal</a></p>

<div class="table-wrapper">
    <table>
        <thead>
            <tr><th>Title</th><th>Collected</th><th>Starts</th><th>Ends</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($items as [$goal, $data])
            <tr>
                <td>{{ $goal->title }}</td>
                <td>€{{ number_format($data['collected_amount'], 2) }} / €{{ number_format($data['target_amount'], 2) }} ({{ $data['percent'] }}%)</td>
                <td>{{ $goal->starts_at->timezone(config('shop.timezone'))->format('Y-m-d H:i') }}</td>
                <td>{{ $goal->ends_at->timezone(config('shop.timezone'))->format('Y-m-d H:i') }}</td>
                <td>{{ ucfirst($data['status']) }}</td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('admin.donation-goals.edit', $goal) }}" class="btn-admin btn-admin-secondary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.donation-goals.destroy', $goal) }}" style="display:inline;" onsubmit="return confirm('Delete this goal?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-admin btn-admin-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No donation goals yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
