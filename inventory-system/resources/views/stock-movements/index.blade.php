@extends('layouts.app')

@section('title', 'Stock Movements')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-arrow-left-right"></i> Stock Movements</h2>
    <a href="{{ route('admin.stock-movements.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Record Movement
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Notes</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movements as $movement)
                    <tr>
                        <td><strong>{{ $movement->product->name }}</strong></td>
                        <td>
                            <span class="badge {{ $movement->type === 'in' ? 'bg-success' : 'bg-danger' }}">
                                <i class="bi bi-arrow-{{ $movement->type === 'in' ? 'down' : 'up' }}"></i>
                                {{ strtoupper($movement->type) }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->notes ?? '-' }}</td>
                        <td>{{ $movement->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $movements->links() }}
        </div>
    </div>
</div>
@endsection
