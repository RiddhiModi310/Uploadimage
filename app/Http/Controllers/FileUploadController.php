<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileUploadController extends Controller
{
     public function upload(Request $request)
    {
       // $file = $request->file('myfile'); // file input name

       // echo 'File Name: ' . $file->getClientOriginalName();
        //echo '<br>';
        //echo 'File Extension: ' . $file->getClientOriginalExtension();
        //echo '<br>';
        //echo 'File Real Path: ' . $file->getRealPath();
        //echo '<br>';
        //echo 'File Size: ' . $file->getSize();
        //echo '<br>';
        //echo 'File Mime Type: ' . $file->getMimeType();

        //$destinationPath = public_path('uploads');
        //$file->move($destinationPath, $file->getClientOriginalName());

        $request->validate([
            'myfile' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $file = $request->file('myfile');

        $filename = time() . '.' . $file->getClientOriginalExtension();

        // store in storage/app/public/uploads
        $file->storeAs('uploads', $filename, 'public');

        return back()->with('image', $filename);

    }
}
