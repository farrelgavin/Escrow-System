@extends('layouts.app')

@section('content')
<style>
    .back-link { display: inline-flex; align-items: center; gap: 8px; color: #64748b; text-decoration: none; font-weight: 600; margin-bottom: 20px; transition: color 0.2s; }
    .back-link:hover { color: #334155; }

    .page-title { font-size: 1.8rem; font-weight: 800; color: #1e293b; letter-spacing: -0.5px; margin: 0 0 10px 0; }
    
    .panel { background: white; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
    .panel-header { background: #f8fafc; padding: 20px 25px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .panel-title { margin: 0; font-size: 1.1rem; font-weight: 700; color: #334155; }
    .panel-body { padding: 25px; }

    .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; }
    .info-label { font-size: 0.85rem; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 8px; }
    .info-value { font-size: 1rem; color: #1e293b; font-weight: 500; }

    .evidence-box { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 20px; text-align: center; color: #64748b; }

    /* Form Styles */
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-weight: 600; color: #334155; margin-bottom: 8px; }
    .form-control, .form-select { width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; outline: none; transition: border 0.2s; }
    .form-control:focus, .form-select:focus { border-color: #4f46e5; ring: 2px solid rgba(79, 70, 229, 0.1); }
    
    .radio-card-group { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .radio-card { position: relative; }
    .radio-card input { position: absolute; opacity: 0; cursor: pointer; }
    .radio-content { 
        display: block; padding: 15px; border: 2px solid #e2e8f0; border-radius: 12px; cursor: pointer; transition: all 0.2s; 
        text-align: center;
    }
    .radio-card input:checked + .radio-content { border-color: #4f46e5; background: #eef2ff; }
    .radio-title { display: block; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
    .radio-desc { font-size: 0.85rem; color: #64748b; }

    .btn-submit { background: #4f46e5; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; cursor: pointer; width: 100%; font-size: 1rem; transition: background 0.2s; }
    .btn-submit:hover { background: #4338ca; }

    .bg-danger-light { background: #fee2e2; padding: 15px; border-radius: 8px; color: #991b1b; }
</style>

<div class="container-fluid">
    <a href="{{ route('admin.disputes') }}" class="back-link">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        Back to Disputes
    </a>

    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px;">
        <div>
            <h1 class="page-title">Case #{{ $escrow->id }}: {{ $escrow->title }}</h1>
            <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                STATUS: {{ strtoupper($escrow->status) }}
            </span>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">Total Amount</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #15803d;">Rp {{ number_format($escrow->amount, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Dispute Context -->
    <div class="panel">
        <div class="panel-header">
            <h3 class="panel-title">Dispute Details</h3>
        </div>
        <div class="panel-body">
            @if($escrow->dispute)
                <div class="bg-danger-light" style="margin-bottom: 25px;">
                    <strong>Reason for Dispute:</strong>
                    <p style="margin: 5px 0 0 0;">{{ $escrow->dispute->reason }}</p>
                </div>
            @endif

            <div class="info-grid">
                <div>
                    <h4 style="margin-bottom: 15px; color: #334155;">Buyer (Depositor)</h4>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0369a1; font-weight: bold;">
                            {{ substr($escrow->buyer->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 600;">{{ $escrow->buyer->name }}</div>
                            <div style="font-size: 0.9rem; color: #64748b;">{{ $escrow->buyer->email }}</div>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 style="margin-bottom: 15px; color: #334155;">Seller (Beneficiary)</h4>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: #fef9c3; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #854d0e; font-weight: bold;">
                            {{ substr($escrow->seller->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 600;">{{ $escrow->seller->name }}</div>
                            <div style="font-size: 0.9rem; color: #64748b;">{{ $escrow->seller->email }}</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                 <h4 style="margin-bottom: 15px; color: #334155;">Evidence</h4>
                 @if($escrow->dispute && $escrow->dispute->evidences->count() > 0)
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px;">
                        @foreach($escrow->dispute->evidences as $evidence)
                            <a href="{{ Storage::url($evidence->file_path) }}" target="_blank" style="display: block; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0;">
                                @if(in_array(pathinfo($evidence->file_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif']))
                                    <img src="{{ Storage::url($evidence->file_path) }}" style="width: 100%; height: 100px; object-fit: cover;">
                                @else
                                    <div style="height: 100px; display: flex; align-items: center; justify-content: center; background: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.8rem;">
                                        FILE
                                    </div>
                                @endif
                                <div style="padding: 8px; font-size: 0.75rem; background: white; text-align: center; border-top: 1px solid #f1f5f9;">
                                    View Evidence
                                </div>
                            </a>
                        @endforeach
                    </div>
                 @else
                    <div class="evidence-box">No evidence uploaded by either party.</div>
                 @endif
            </div>
        </div>
    </div>

    <!-- Judge Panel -->
    <div class="panel" style="border: 2px solid #4f46e5;">
        <div class="panel-header" style="background: #eef2ff;">
            <h3 class="panel-title" style="color: #4f46e5;">👩‍⚖️ Admin Judgement Panel</h3>
        </div>
        <div class="panel-body">
            <form action="{{ route('admin.disputes.resolve', $escrow->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Resolution Decision</label>
                    <div class="radio-card-group">
                        <label class="radio-card">
                            <input type="radio" name="resolution" value="release_seller" required>
                            <span class="radio-content">
                                <span class="radio-title">Release to Seller</span>
                                <span class="radio-desc">Buyer loses dispute. Funds released to Seller.</span>
                            </span>
                        </label>
                        <label class="radio-card">
                            <input type="radio" name="resolution" value="refund_buyer" required>
                            <span class="radio-content">
                                <span class="radio-title">Refund to Buyer</span>
                                <span class="radio-desc">Seller loses dispute. Funds returned to Buyer.</span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Platform Admin Fee (IDR)</label>
                    <input type="number" name="admin_fee" class="form-control" value="0" min="0" max="{{ $escrow->amount }}">
                    <small style="color: #64748b; display: block; margin-top: 5px;">
                        Deducted from the payout amount. If refunding buyer, typically 0 unless penalty applies.
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-label">Final Verdict Reason</label>
                    <textarea name="notes" rows="4" class="form-control" placeholder="Explain the reason for this decision..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">Resolve Dispute & Finalize Transaction</button>
            </form>
        </div>
    </div>
</div>
@endsection
