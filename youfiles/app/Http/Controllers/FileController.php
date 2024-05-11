<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\FileGestionController;
use Illuminate\Filesystem\FilesystemManager;

class FileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('files.home', [
            'files' => File::with('creator')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Go to the crreation form
        return view('files.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // All the validations
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|string|max:25',
                'description' => 'required|string|max:1023',
                'file' => 'required',
            ],
            [
                'file.required' => 'Please select a file.',
            ]
        );

        // If something wrong, we return on the form with errors
        if ($validator->fails()) {
            return redirect(route('files.create'))
                ->withErrors($validator)
                ->withInput();
        }

        // Get the file infos
        $file = $request->file('file');
        $file_name = $file->getClientOriginalName();

        // Create the array for the eloquent relation
        $validate = [
            'name' => $request->name,
            'description' => $request->description,
            'link' => str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/encrypted_" . $file_name
        ];

        // Encrypt and store the file
        $validator->after(function ($validator) use ($file) {

            //The path where all the files are stored
            $path = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files";

            $encrypted_info = app(FileGestionController::class)->file_encrypt($file);

            // Save infos in a file for future decryption
            if (!($encrypted_info_file = fopen($path . "/eif.txt", "a+"))) {
                $validator->errors()->add(
                    'file',
                    'Unable to save the file\'s data.'
                );
            }

            //Save the infos
            fwrite($encrypted_info_file, $encrypted_info[0] . "," . $encrypted_info[1] . "\n");

            //Close the file
            fclose($encrypted_info_file);
        });

        // If something wrong, we return on the form with errors
        if ($validator->fails()) {
            return redirect(route('files.create'))
                ->withErrors($validator)
                ->withInput();
        }

        // Create the eloquent relation
        $request->user()->files()->create($validate);

        // Redirect to home
        return redirect(route('files.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(file $file)
    {
        return view('files.show', [
            'file' => $file,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(file $file)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, file $file)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(file $file)
    {
        //
    }
}
