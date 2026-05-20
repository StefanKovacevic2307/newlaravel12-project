@extends('layout')

@section('content')

<div style="max-width:600px; margin:50px auto; font-family:Arial;">

    <div style="
        background:#fff;
        padding:25px;
        border-radius:12px;
        box-shadow:0 5px 20px rgba(0,0,0,0.1);
    ">

        <h2 style="margin-bottom:20px;">📦 Detalji pošiljke</h2>

        <p><strong>From:</strong> {{ $shipment->from_city }} ({{ $shipment->from_country }})</p>
        <p><strong>To:</strong> {{ $shipment->to_city }} ({{ $shipment->to_country }})</p>

        <hr style="margin:15px 0;">

        <p><strong>💰 Cena:</strong> {{ $shipment->price }} €</p>

        <p>
            <strong>Status:</strong>
            <span style="
                padding:5px 10px;
                border-radius:20px;
                color:white;
                font-size:12px;
                background:
                @if($shipment->status == 'completed') #28a745
                @elseif($shipment->status == 'pending') #ffc107
                @else #007bff
                @endif;
            ">
                {{ strtoupper($shipment->status) }}
            </span>
        </p>

        <hr style="margin:15px 0;">

        <p><strong>📝 Detalji:</strong></p>
        <p style="color:#555;">{{ $shipment->details }}</p>

        <hr style="margin:20px 0;">

        <a href="{{ route('shipments.index') }}" style="
            display:inline-block;
            padding:10px 15px;
            background:#333;
            color:white;
            border-radius:6px;
            text-decoration:none;
        ">
            ← Nazad
        </a>

    </div>

</div>

<div>
    @foreach($shipment->documents as $document)
        <a href="/storage/documents/{{ $document->document_name }}">{{ $document->document_name }}</a>
    @endforeach
</div>

@endsection
