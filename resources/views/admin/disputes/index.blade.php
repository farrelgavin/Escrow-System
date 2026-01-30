@extends('layouts.app')

@section('content')
<style>
    .page-header { margin-bottom: 30px; }
    .page-title { font-size: 2rem; font-weight: 800; color: #1e293b; letter-spacing: -0.5px; }
    .page-subtitle { color: #64748b; margin-top: 5px; }
    
    .dispute-card {
        background: white; border-radius: 16px; padding: 0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0; overflow: hidden;
        margin-bottom: 20px;
        transition: transform 0.2s;
    }
    .dispute-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    
    .dispute-header {
        background: #f8fafc; padding: 20px 25px; border-bottom: 1px solid #f1f5f9;
        display: flex; justify-content: space-between; align-items: center;
    }
    .dispute-body { padding: 25px; }
    .dispute-footer {
        padding: 15px 25px; background: #fff; border-top: 1px solid #f1f5f9;
        display: flex; justify-content: flex-end; gap: 10px;
    }

    .badge {
        padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .badge-buyer { background: #e0f2fe; color: #0369a1; }
    .badge-seller { background: #fef9c3; color: #854d0e; }
    .badge-amount { background: #dcfce7; color: #15803d; font-size: 0.9rem; }

    .btn-action {
        background: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; 
        text-decoration: none; font-weight: 600; font-size: 0.9rem; border: none; cursor: pointer;
        transition: background 0.2s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-action:hover { background: #4338ca; }
</style>

<div class="page-header">
    <h1 class="page-title">Dispute Resolution</h1>
    <p class="page-subtitle">Manage and resolve active disputes between buyers and sellers.</p>
</div>

<div style="display: grid; gap: 20px;">
    @forelse($escrows as $escrow)
        <div class="dispute-card">
            <div class="dispute-header">
                <div>
                    <span style="font-family: monospace; color: #94a3b8; font-size: 0.9rem;">#{{ $escrow->id }}</span>
                    <h3 style="margin: 5px 0 0 0; font-size: 1.1rem; font-weight: 700;">{{ $escrow->title }}</h3>
                </div>
                <div class="badge badge-amount">
                    Rp {{ number_format($escrow->amount, 0, ',', '.') }}
                </div>
            </div>
            <div class="dispute-body">
                <div style="display: flex; gap: 40px; margin-bottom: 20px;">
                    <div>
                        <div style="font-size: 0.8rem; text-transform: uppercase; color: #94a3b8; font-weight: 700;">Buyer</div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-top: 5px;">
                            <div style="width: 32px; height: 32px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0369a1; font-weight: bold;">
                                {{ substr($escrow->buyer->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 600; color: #1e293b;">{{ $escrow->buyer->name }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">{{ $escrow->buyer->email }}</div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; text-transform: uppercase; color: #94a3b8; font-weight: 700;">Seller</div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-top: 5px;">
                            <div style="width: 32px; height: 32px; background: #fef9c3; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #854d0e; font-weight: bold;">
                                {{ substr($escrow->seller->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 600; color: #1e293b;">{{ $escrow->seller->name }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">{{ $escrow->seller->email }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($escrow->dispute)
                <div style="background: #fff1f2; border-left: 4px solid #e11d48; padding: 15px; border-radius: 0 8px 8px 0;">
                    <strong style="color: #9f1239; display: block; margin-bottom: 5px;">Dispute Reason:</strong>
                    <p style="margin: 0; color: #881337;">{{ $escrow->dispute->reason }}</p>
                </div>
                @endif
            </div>
            <div class="dispute-footer">
                <a href="{{ route('admin.disputes.show', $escrow->id) }}" class="btn-action">
                    <span>Review Case</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    @empty
        <div style="text-align: center; padding: 60px; color: #94a3b8;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 60px; height: 60px; margin-bottom: 20px; opacity: 0.5;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3>No Active Disputes</h3>
            <p>Great job! All transactions are proceeding smoothly.</p>
        </div>
    @endforelse

    {{ $escrows->links() }}
</div>
@endsection