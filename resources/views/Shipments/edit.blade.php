@extends('layout')

@section('content')

<div style="max-width:700px; margin:40px auto; font-family:Arial;">

    <h1 style="text-align:center;">✏️ Izmeni pošiljku</h1>

    <form method="POST" action="{{ route('shipments.update', $shipment->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label style="font-weight:bold;">👤 User ID</label>
        <input type="number" name="user_id" value="{{ $shipment->user_id }}"
        style="width:100%; padding:10px; margin:10px 0;" required>

         <label style="font-weight:bold;">👤 Client ID</label>
        <input type="number" name="client_id" value="{{ $shipment->client_id }}"
        style="width:100%; padding:10px; margin:10px 0;" required>

        <input type="text" name="title" value="{{ $shipment->title }}" placeholder="Naziv pošiljke" required style="width:100%; padding:10px; margin:10px 0;">

        <input type="text" name="from_city" value="{{ $shipment->from_city }}" placeholder="Grad polaska" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="text" name="from_country" value="{{ $shipment->from_country }}" placeholder="Država polaska" required style="width:100%; padding:10px; margin:10px 0;">

        <input type="text" name="to_city" value="{{ $shipment->to_city }}" placeholder="Grad dolaska" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="text" name="to_country" value="{{ $shipment->to_country }}" placeholder="Država dolaska" required style="width:100%; padding:10px; margin:10px 0;">

        <input type="number" name="price" value="{{ $shipment->price }}" placeholder="Cena (€)" required style="width:100%; padding:10px; margin:10px 0;">

        <select name="status" style="width:100%; padding:10px; margin:10px 0;">
            <option value="pending" {{ $shipment->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $shipment->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ $shipment->status == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <textarea name="details" placeholder="Detalji..." style="width:100%; padding:10px; margin:10px 0;">{{ $shipment->details }}</textarea>

        <label style="font-weight:bold;">📎 Dodaj nove dokumente / slike</label>
        <input multiple type="file" name="document[]" class="form-control"
               style="width:100%; padding:10px; margin:10px 0;"
               accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

        <button type="submit" style="
            width:100%;
            padding:12px;
            background:#28a745;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
        ">
            💾 Sačuvaj izmene
        </button>

    </form>

</div>

@endsection
