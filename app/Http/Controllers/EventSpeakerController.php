<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{EventSpeaker};

class EventSpeakerController extends Controller
{
    public function index()
    {
        // Retrieve all speakers (or paginate if desired)
        $speakers = EventSpeaker::orderBy('created_at', 'desc')->get();
        return view('eventspeakers.index', compact('speakers'));
    }
    
    public function create()
    {
        return view('eventspeakers.create');
    }

    public function edit(EventSpeaker $speaker)
    {
        return view('eventspeakers.edit', compact('speaker'));
    }

    /**
     * Store a newly uploaded speaker.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['name', 'title', 'description']);

        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/speakers');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);
            $data['image'] = '/uploads/speakers/' . $imageName;
        }

        EventSpeaker::create($data);

        return redirect()->route('eventspeakers.index')->with('success', 'Speaker uploaded successfully.');
    }

    public function update(Request $request, EventSpeaker $speaker)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['name', 'title', 'description']);

        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/speakers');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);
            $data['image'] = '/uploads/speakers/' . $imageName;
        }

        $speaker->update($data);

        return redirect()->route('eventspeakers.index')->with('success', 'Speaker updated successfully.');
    }

    public function destroy(EventSpeaker $speaker)
    {
        if ($speaker->image && file_exists(public_path($speaker->image))) {
            unlink(public_path($speaker->image));
        }

        $speaker->delete();
        return redirect()->route('eventspeakers.index')->with('success', 'Speaker deleted successfully.');
    }
}
