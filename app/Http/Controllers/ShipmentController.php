<?php

namespace App\Http\Controllers;

use App\Models\Shipments;
use Illuminate\Http\Request;
use App\Http\Requests\NewShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

class ShipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */public function index()
{
    Gate::authorize('canViewCreationPage',Shipments::class);

    $shipments = Cache::remember('unassigned_shipments', 600,
        fn () => Shipments::UnassingedShipments()->get()


    );

    return view('shipments.index', [
        'shipments' => $shipments
    ]);

}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('shipments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewShipmentRequest  $request)
    {
       // if(Auth::user()->role !== User::ROLE_ADMINISTRATOR){
           // die("niste admin");
       // }

        Gate::authorize('create',Shipments::class);

        Shipments::create($request->validated());

         $filePath = null;
         $fileType = null;

        if ($request->hasFile('document')) {
        $file = $request->file('document');
        $extension = strtolower($file->getClientOriginalExtension());

        // Ako je fajl slika
        if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
            $filePath = $file->store('shipments/images', 'public');
            $fileType = 'image';
        }
        // Ako je dokument (PDF ili Word)
        elseif (in_array($extension, ['pdf', 'doc', 'docx'])) {
            $filePath = $file->store('shipments/documents', 'public');
            $fileType = 'document';
        }
    }

        return redirect()->route('shipments.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Shipments $shipment)
    {
         Gate::authorize('canViewShipment', $shipment);
         return view('shipments.show', compact($shipment));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shipments $shipment)
    {
        Gate::authorize('viewPage', $shipment);
        return view('shipments.edit', compact('shipment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShipmentRequest $request, Shipments $shipment)
    {
         Cache::forget('UnassingedShipments');
        $shipment->update($request->validated());
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shipments $shipments)
    {
         Cache::forget('UnassingedShipments');
    }
        public function assignUser(Request $request, Shipments $shipment): RedirectResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $shipment->user_id = $request->user_id;
        $shipment->status = Shipments::STATUS_IN_PROGRESS;
        $shipment->save();

        Cache::forget('UnassingedShipments');

        return redirect()->back();

    }
}
