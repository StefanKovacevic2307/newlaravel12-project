@extends('layout')

@section('content')

<div style="max-width: 900px; margin: 40px auto; font-family: Arial;">

    <h1 style="text-align:center; margin-bottom:30px;">🚚 Lista pošiljki</h1>

    @foreach($shipments as $shipment)
        <div style="
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: 0.2s;
        "
        onmouseover="this.style.transform='scale(1.02)'"
        onmouseout="this.style.transform='scale(1)'"
        >

            <h2 style="margin:0; color:#333;">
                {{ $shipment->title }}
            </h2>

            <p style="margin:8px 0; color:#777;">
                {{ $shipment->from_city }} → {{ $shipment->to_city }}
            </p>

            <p style="margin:8px 0;">
                💰 <strong>{{ $shipment->price }} €</strong>
            </p>

            <p style="
                display:inline-block;
                padding:5px 12px;
                border-radius:20px;
                font-size:12px;
                background:
                @if($shipment->status == 'completed') #28a745
                @elseif($shipment->status == 'pending') #ffc107
                @else #007bff
                @endif;
                color:white;
            ">
                {{ strtoupper($shipment->status) }}
            </p>
                <a href="{{ route('shipments.show', ['shipment' => $shipment->id]) }}">
                     View shipment
                </a>

                <form method="POST" action="{{ route( 'shipments.assignUser' ,['shipment'=>$shipment->id]) }}">

                    <select name="user">
                        @foreach(\App\Models\User::all() as $user)
                            <option value="{{ $user->id }}">{{ $user->id }}</option>
                        @endforeach
                    </select>
                    <button>Save</button>
                </form>
        </div>
    @endforeach

</div>

@endsection
