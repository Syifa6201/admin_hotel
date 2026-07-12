<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->search) {

            $query->where('room_number', 'like', '%' . $request->search . '%')
                  ->orWhere('room_type', 'like', '%' . $request->search . '%');

        }

        if ($request->status) {

            $query->where('status', $request->status);

        }

        $rooms = $query->latest()->paginate(10);

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'room_number'=>'required|unique:rooms',

            'room_type'=>'required',

            'capacity'=>'required|integer',

            'price'=>'required|numeric',

            'status'=>'required',

            'image'=>'nullable|image'

        ]);

        $image = null;

        if($request->hasFile('image')){

            $image = $request->file('image')->store('rooms','public');

        }

        Room::create([

            'room_number'=>$request->room_number,

            'room_type'=>$request->room_type,

            'capacity'=>$request->capacity,

            'price'=>$request->price,

            'status'=>$request->status,

            'image'=>$image

        ]);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success','Data kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit',compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([

            'room_number'=>'required',

            'room_type'=>'required',

            'capacity'=>'required',

            'price'=>'required',

            'status'=>'required'

        ]);

        if($request->hasFile('image')){

            if($room->image){

                Storage::disk('public')->delete($room->image);

            }

            $room->image = $request->file('image')->store('rooms','public');

        }

        $room->room_number=$request->room_number;
        $room->room_type=$request->room_type;
        $room->capacity=$request->capacity;
        $room->price=$request->price;
        $room->status=$request->status;

        $room->save();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success','Data kamar berhasil diubah.');
    }

    public function destroy(Room $room)
    {
        if($room->image){

            Storage::disk('public')->delete($room->image);

        }

        $room->delete();

        return back()->with('success','Data kamar berhasil dihapus.');
    }
}