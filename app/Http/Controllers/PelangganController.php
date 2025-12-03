<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Multipleuploads;
use Illuminate\Support\Facades\Storage;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $filterableColumns = ['gender'];
        $searchableColumns = ['first_name','last_name','email'];

       $data['dataPelanggan'] = Pelanggan::query()
        ->with('files')
        ->filter($request, $filterableColumns)
        ->search($request, $searchableColumns)
        ->paginate(5)
        ->withQueryString();

        return view('admin.pelanggan.index', $data);
    }

    public function create()
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $data['first_name'] = $request->first_name;
        $data['last_name'] = $request->last_name;
        $data['birthday'] = $request->birthday;
        $data['gender'] = $request->gender;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('pelanggan', 'public');
        }

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Penambahan Data Berhasil!');
    }

   public function show($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $files = Multipleuploads::where('ref_table', 'pelanggan')
            ->where('ref_id', $id)
            ->get();

        return view('admin.pelanggan.show', compact('pelanggan', 'files'));
    }






    public function edit(string $id)
    {
        $data['dataPelanggan'] = Pelanggan::findOrFail($id);
        return view('admin.pelanggan.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->first_name = $request->first_name;
        $pelanggan->last_name = $request->last_name;
        $pelanggan->birthday = $request->birthday;
        $pelanggan->gender = $request->gender;
        $pelanggan->email = $request->email;
        $pelanggan->phone = $request->phone;

        if ($request->hasFile('profile_picture')) {
            if ($pelanggan->profile_picture) {
                Storage::disk('public')->delete($pelanggan->profile_picture);
            }

            $pelanggan->profile_picture = $request->file('profile_picture')->store('pelanggan', 'public');
        }

        $pelanggan->save();

        return redirect()->route('pelanggan.index')->with('success','Perubahan Data Berhasil!');
    }

    // ============================
    // MULTIPLE FILES UPLOAD
    // ============================

    public function uploadFiles(Request $request)
    {
        $request->validate([
            'filename.*' => 'mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'ref_table' => 'required|string',
            'ref_id' => 'required|integer',
        ]);

        if ($request->hasFile('filename')) {
            foreach ($request->file('filename') as $file) {
                if (!$file->isValid()) continue;

                $filename = time() . '-' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $file->storeAs('uploads', $filename, 'public');

                Multipleuploads::create([
                    'filename'  => $filename,
                    'ref_table' => $request->ref_table,
                    'ref_id'    => $request->ref_id,
                ]);
            }
        }

        return back()->with('success', 'File berhasil diupload!');
    }

    public function deleteFile($id)
    {
        $file = Multipleuploads::findOrFail($id);

        if (Storage::disk('public')->exists('uploads/' . $file->filename)) {
            Storage::disk('public')->delete('uploads/' . $file->filename);
        }

        $file->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }

    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->delete();

        if ($pelanggan->profile_picture) {
            Storage::disk('public')->delete($pelanggan->profile_picture);
        }

        return redirect()->route('pelanggan.index')->with('success', 'Data Berhasil Dihapus');
    }
}
