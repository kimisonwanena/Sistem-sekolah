
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Menampilkan semua pesan kontak
     */
    public function index()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.kontak.index', compact('contacts'));
    }

    /**
     * Menampilkan detail pesan kontak
     */
    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        
        // Update status menjadi dibaca jika masih baru
        if ($contact->status === 'baru') {
            $contact->update(['status' => 'dibaca']);
        }
        
        return view('admin.kontak.show', compact('contact'));
    }

    /**
     * Mengupdate status pesan kontak
     */
    public function updateStatus(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:baru,dibaca,ditindaklanjuti,selesai',
            'catatan' => 'nullable|string',
        ]);

        $contact->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('admin.kontak.index')->with('success', 'Status pesan berhasil diperbarui.');
    }

    /**
     * Menghapus pesan kontak
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.kontak.index')->with('success', 'Pesan berhasil dihapus.');
    }
}


