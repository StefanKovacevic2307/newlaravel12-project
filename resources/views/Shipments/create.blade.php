@extends('layout')

@section('content')

<div style="max-width:700px; margin:40px auto; font-family:Arial;">

    <h1 style="text-align:center;">➕ Nova pošiljka</h1>

    <form method="POST" action="{{ route('shipments.store') }}" enctype="multipart/form-data">
        @csrf

         <label style="font-weight:bold;">👤 Client ID</label>
        <input type="number" name="client_id" value="{{ old('client_id') }}"
        style="width:100%; padding:10px; margin:10px 0;" required>
        <input type="text" name="title" placeholder="Naziv pošiljke" required style="width:100%; padding:10px; margin:10px 0;">

        <input type="text" name="from_city" placeholder="Grad polaska" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="text" name="from_country" placeholder="Država polaska" required style="width:100%; padding:10px; margin:10px 0;">

        <input type="text" name="to_city" placeholder="Grad dolaska" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="text" name="to_country" placeholder="Država dolaska" required style="width:100%; padding:10px; margin:10px 0;">

        <input type="number" name="price" placeholder="Cena (€)" required style="width:100%; padding:10px; margin:10px 0;">

        <select name="status" style="width:100%; padding:10px; margin:10px 0;">
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>



        <textarea name="details" placeholder="Detalji..." style="width:100%; padding:10px; margin:10px 0;"></textarea>
          <label style="font-weight:bold;">📎 Upload dokumenta ili slike</label>
        <input multiple type="file" name="document[]" class="form-control"
               style="width:100%; padding:10px; margin:10px 0;"
               accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
        <button type="submit" style="
            width:100%;
            padding:12px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
        ">
            💾 Sačuvaj
        </button>

    </form>

</div>

@endsection
