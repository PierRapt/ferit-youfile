<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\FileGestionController;
use Exception;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Collection;
use App\Models\User;
use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isNull;
use Illuminate\Support\Facades\Auth;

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
                'name' => 'required|string|max:63',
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
            'link' => " ",
            'comments_xml' => " ",
        ];

        // Create the eloquent relation
        $file_db = $request->user()->files()->create($validate);

        if ($request->hasFile('file')) {
            // Get the file infos
            $new_file = $request->file('file');
            $new_file_name = $new_file->getClientOriginalName();

            // Create the array for the eloquent relation
            $validate['link'] = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/encrypted_" . $new_file_name;

            //Delete old file

            $path = $file_db->link;
            // Check if the file exist
            if (file_exists(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt")) {
                if (!($encrypted_info_file = fopen(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt", "a+"))) {
                    $validator->errors()->add(
                        'file',
                        __("Unable to open the data of the file")
                    );
                }

                if (filesize(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt") > 0) {
                    //Read the infos
                    $infos = fread($encrypted_info_file, filesize(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt"));

                    // Close the file
                    fclose($encrypted_info_file);

                    // Let's find the matching line
                    $pattern = "/" . floatval($file_db->id) . ",(.*)/";
                    preg_match_all($pattern, $infos, $matches);

                    if (!isNull($matches[0])) {
                        // Delete the line
                        $contents = str_replace($matches[0][0] . "\n", '', $infos);

                        //Reopen the file to rewite it
                        $encrypted_info_file = fopen(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt", "a+");

                        // Rewrite the file
                        fwrite($encrypted_info_file, $contents);

                        // Close the file
                        fclose($encrypted_info_file);
                    }
                }
            }
            // Check if the file exist
            if (file_exists($path)) {
                // Delete the file
                unlink($path);
            }
            // Encrypt and store the file


            //The path where all the files are stored
            $path = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files";

            $encrypted_info = app(FileGestionController::class)->file_encrypt($file);

            // Save infos in a file for future decryption
            if (!($encrypted_info_file = fopen($path . "/eif.txt", "a+"))) {
                $validator->errors()->add(
                    'file',
                    __("Unable to save the file data.")
                );
            }

            $file_db->link = $encrypted_info[0];

            //Save the infos
            fwrite($encrypted_info_file, floatval($file_db->id) . "," . $encrypted_info[1] . "\n");

            //Close the file
            fclose($encrypted_info_file);


            // If something wrong, we return on the form with errors
            if ($validator->fails()) {
                return redirect(route('files.create'))
                    ->withErrors($validator)
                    ->withInput();
            }

            //Create comments file

            //The path where all the files are stored
            $path = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/xml/" . $file_db->id . "_comments.xml";

            // Save infos in a file for future decryption
            if (!($xml_comments_file = fopen($path, "a+"))) {
                $validator->errors()->add(
                    'file',
                    __("Unable to create the xml file for comments.")
                );
            }

            //Save the infos
            fwrite($xml_comments_file, "<?xml version='1.0' encoding='UTF-8'?>\n<dataset>\n</dataset>");

            //Close the file
            fclose($xml_comments_file);

            $file_db->comments_xml = $path;


            // If something wrong, we return on the form with errors
            if ($validator->fails()) {
                return redirect(route('files.create'))
                    ->withErrors($validator)
                    ->withInput();
            }
        }
        // Update the eloquent relation
        $file_db->save();

        // Redirect to home
        return redirect(route('files.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(file $file)
    {
        // If error occure 
        $error = "";
        //Retrive comments

        //The file path as an array
        $file_array = explode("/", $file->comments_xml);
        //The name of the file
        $file_name = $file_array[array_key_last($file_array)];

        //We check that the file has the correct extention
        if (explode(".", $file_name)[1] != "xml") {
            $error = __("Expected an .xml file, found a .") . explode(".", $file_name)[1];
        }

        //Try to load the file
        if (!($xml = simplexml_load_file($file->comments_xml))) {
            $error = __("Impossible to open the file ") . $file->comments_xml;
        }

        //The array in which we store the data
        $comments = [];

        //Iteration through all the comments in the xml
        foreach ($xml->comment as $comment) {
            //The array for one comment
            $comment_data = [];
            //We store each information in the array
            $comment_data['id'] = $comment->id . "";
            $comment_data['user'] = User::find($comment->user_id);
            $comment_data['text'] = $comment->text;
            $comment_data['date'] = $comment->date;

            $subcomments = [];
            //Iteration through all the sub comments in the xml
            foreach ($comment->subcomment as $subcomment) {
                //The array for one comment
                $subcomment_data = [];

                //We store each information in the array
                $subcomment_data['id'] = $subcomment->id;
                $subcomment_data['user'] = User::find($subcomment->user_id);
                $subcomment_data['text'] = $subcomment->text;
                $subcomment_data['date'] = $subcomment->date;

                $subcomments[] = $subcomment_data;
            }

            $subcomments = new Collection($subcomments);
            $comment_data['subcomments'] = $subcomments;

            //Add the comment data in the data list
            $comments[] = $comment_data;
        }
        $comments = new Collection($comments);

        $reply_id = -1;
        if ($xml->reply_id) {
            $reply_id = $xml->reply_id;
        }

        return view('files.show', [
            'file' => $file,
            'comments' => $comments,
            'error' => $error,
            'reply_id' => $reply_id,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(file $file)
    {
        Gate::authorize('update', $file);

        return view('files.edit', [
            'file' => $file,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, file $file)
    {
        Gate::authorize('update', $file);

        // All the validations
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|string|max:63',
                'description' => 'required|string|max:1023',
            ]
        );

        // If something wrong, we return on the form with errors
        if ($validator->fails()) {
            return redirect(route('files.edit', $file))
                ->withErrors($validator)
                ->withInput();
        }

        // Create the array for the eloquent relation
        $validate = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        if ($request->hasFile('file')) {
            // Get the file infos
            $new_file = $request->file('file');
            $new_file_name = $new_file->getClientOriginalName();

            // Create the array for the eloquent relation
            $validate['link'] = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/encrypted_" . $new_file_name;

            //Delete old file

            $path = $file->link;

            // Check if the file exist
            if (!file_exists($path)) {
                $validator->errors()->add(
                    'file',
                    __("Cannot find the file ") . $path
                );
            }

            if (!($encrypted_info_file = fopen(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt", "a+"))) {
                $validator->errors()->add(
                    'file',
                    __("Unable to open the data of the file")
                );
            }

            //Read the infos
            $infos = fread($encrypted_info_file, filesize(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt"));

            // Close the file
            fclose($encrypted_info_file);

            // Let's find the matching line
            $pattern = "/" . floatval($file->id) . ",(.*)/";
            if (!(preg_match_all($pattern, $infos, $matches))) {
                $validator->errors()->add(
                    'file',
                    __("Unable to find the file data")
                );
            }

            // Delete the line
            $contents = str_replace($matches[0][0] . "\n", '', $infos);

            //Reopen the file to rewite it
            $encrypted_info_file = fopen(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt", "w+");

            // Rewrite the file
            fwrite($encrypted_info_file, $contents);

            // Close the file
            fclose($encrypted_info_file);

            // Delete the file
            unlink($path);

            // Encrypt and store the file


            //The path where all the files are stored
            $path = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files";

            $encrypted_info = app(FileGestionController::class)->file_encrypt($new_file);

            // Save infos in a file for future decryption
            if (!($encrypted_info_file = fopen($path . "/eif.txt", "a+"))) {
                $validator->errors()->add(
                    'file',
                    __("Unable to save the file data.")
                );
            }

            $file->link = $encrypted_info[0];
            //Save the infos
            fwrite($encrypted_info_file, floatval($file->id) . "," . $encrypted_info[1] . "\n");

            //Close the file
            fclose($encrypted_info_file);


            // If something wrong, we return on the form with errors
            if ($validator->fails()) {
                return redirect(route('files.edit', $file))
                    ->withErrors($validator)
                    ->withInput();
            }
        }

        // Update the eloquent relation
        $file->fill($validate)->save();

        // Redirect to home
        return redirect(route('files.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, file $file)
    {
        Gate::authorize('delete', $file);

        // All the validations
        $validator = Validator::make(
            $request->all(),
            []
        );

        // If something wrong, we return on the form with errors
        $validator->validate();


        $path = $file->link;

        // Check if the file exist
        if (!file_exists($path)) {
            $validator->errors()->add(
                'file',
                __("Cannot find the file ") . $path
            );
        }

        if (!($encrypted_info_file = fopen(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt", "a+"))) {
            $validator->errors()->add(
                'file',
                __("Unable to open the data of the file")
            );
        }

        //Read the infos
        $infos = fread($encrypted_info_file, filesize(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt"));

        // Close the file
        fclose($encrypted_info_file);

        // Let's find the matching line
        $pattern = "/" . floatval($file->id) . ",(.*)/";
        if (!(preg_match_all($pattern, $infos, $matches))) {
            $validator->errors()->add(
                'file',
                __("Unable to find the file data")
            );
        }

        // Delete the line
        $contents = str_replace($matches[0][0] . "\n", '', $infos);

        //Reopen the file to rewite it
        $encrypted_info_file = fopen(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files/eif.txt", "w+");

        // Rewrite the file
        fwrite($encrypted_info_file, $contents);

        // Close the file
        fclose($encrypted_info_file);

        // Delete the file
        unlink($path);

        // Delete the comments
        unlink($file->comments_xml);


        // If something wrong, we return on the form with errors
        $validator->validate();

        $file->delete();

        return redirect(route('files.index'));
    }

    /**
     * Download form
     */
    public function download_form(int $id)
    {
        $file = File::find($id);

        return view('files.download', [
            'file' => $file,
        ]);
    }

    /**
     * Download the file
     */
    public function download(Request $request, int $id)
    {
        $file = File::find($id);

        // All the validations
        $validator = Validator::make(
            $request->all(),
            [
                'myfolder' => 'required|string|max:1023',
            ]
        );

        // If something wrong, we return on the form with errors
        $validator->validate();


        //The path where all the files are stored
        $path = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . "/../resources/files";

        //if (!isNull($file)) {
        // Get parameters
        //get the file name
        $path_array = explode("/", $file->link);
        $file_name = $path_array[array_key_last($path_array)];

        if (!($encrypted_info_file = fopen($path . "/eif.txt", "a+"))) {
            $validator->errors()->add(
                'myfolder',
                __("Unable to open the data of the file")
            );
        }

        //Read the infos
        $infos = fread($encrypted_info_file, filesize($path . "/eif.txt"));

        $pattern = "/" . floatval($file->id) . ",(.*)/";

        if (!(preg_match_all($pattern, $infos, $matches))) {
            $validator->errors()->add(
                'myfolder',
                __("Unable to find the file data")
            );
        }
        /*$validator->errors()->add(
                'myfolder',
                /*'Infos: ' . var_dump($infos) . '\nPattern: ' . var_dump($pattern) . '\nMatches: ' .
                var_dump($matches)
            );

            exit();*/
        $tmp_file = app(FileGestionController::class)->file_decrypt(array($file->link, $matches[1][0]));

        //Close the file
        fclose($encrypted_info_file);

        //We want to retrive the file name without the "encrypted_" before
        $pattern = "/encrypted_(.*)/";
        preg_match_all($pattern, $file_name, $matches);

        try {
            if (!copy($tmp_file, $request->myfolder . "/" . $matches[1][0])) {
                $validator->errors()->add(
                    'myfolder',
                    __("Impossible to download the file")
                );
            }
        } catch (Exception $ex) {
            $validator->errors()->add(
                'myfolder',
                $ex->getMessage()
            );
        }
        /*} else {
                $validator->errors()->add(
                    'myfolder',
                    'No file to upload!'
                );
            }*/


        // If something wrong, we return on the form with errors
        $validator->validate();

        $file->increment('nb_download');

        return redirect()->route('files.show', [
            'file' => $file,
        ]);
    }

    /**
     * Add a comment
     */
    public function comment(Request $request, int $file_id)
    {
        $file = File::find($file_id);

        // If an error occure
        $error = "";

        // All the validations
        $validator = Validator::make(
            $request->all(),
            [
                'comment' => 'string|max:1023',
            ]
        );

        // If something wrong, we return on the form with errors
        $validator->validate();


        //The path where all the files are stored
        $path = $file->comments_xml;

        //Try to load the file
        if (!($xml = simplexml_load_file($file->comments_xml))) {
            $validator->errors()->add(
                'comment',
                __("Impossible to open the file ") . $file->comments_xml
            );
        }

        if ($xml->reply_id) {
            unset($xml->reply_id[0]);
        }

        if (isset($request->comment)) {
            $comment = $xml->addChild('comment');
            $comment->addChild('id', $request->new_id);
            $comment->addChild('user_id', $request->user()->id);
            $comment->addChild('date', date('Y-m-d'));
            $comment->addChild('text', $request->comment);
        } elseif (isset($request->reply_id)) {
            $xml->addChild('reply_id', $request->reply_id);
        }

        $xml->asXML($path);

        // If something wrong, we return on the form with errors
        $validator->validate();

        return redirect()->route('files.show', [
            'file' => $file,
        ]);
    }

    /**
     * Add a subcomment
     */
    public function subcomment(Request $request, int $file_id, int $comment_id)
    {
        $file = File::find($file_id);

        // If an error occure
        $error = "";

        // All the validations
        $validator = Validator::make(
            $request->all(),
            [
                'subcomment' => 'string|max:1023',
            ]
        );

        // If something wrong, we return on the form with errors
        $validator->validate();


        //The path where all the files are stored
        $path = $file->comments_xml;

        //Try to load the file
        if (!($xml = simplexml_load_file($file->comments_xml))) {
            $validator->errors()->add(
                'comment',
                __("Impossible to open the file ") . $file->comments_xml
            );
        }

        if ($xml->reply_id) {
            unset($xml->reply_id[0]);
        }

        if (isset($request->subcomment)) {
            foreach ($xml->comment as $comment) {
                if ($comment->id == $comment_id) {
                    $subcomment = $comment->addChild('subcomment');
                    $subcomment->addChild('id', $request->new_id);
                    $subcomment->addChild('user_id', $request->user()->id);
                    $subcomment->addChild('date', date('Y-m-d'));
                    $subcomment->addChild('text', $request->subcomment);
                }
            }
        } elseif (isset($request->reply_id)) {
            $xml->addChild('reply_id', $request->reply_id);
        }
        $xml->asXML($path);


        // If something wrong, we return on the form with errors
        $validator->validate();

        return redirect()->route('files.show', [
            'file' => $file,
        ]);
    }

    /**
     * Delete a comment
     */
    public function comment_destroy(Request $request, int $file_id, int $id)
    {
        $file = File::find($file_id);;


        // All the validations
        $validator = Validator::make(
            $request->all(),
            []
        );

        // If something wrong, we return on the form with errors
        $validator->validate();


        //The path where all the files are stored
        $path = $file->comments_xml;

        //Try to load the file
        if (!($xml = simplexml_load_file($file->comments_xml))) {
            $validator->errors()->add(
                'comment',
                __("Impossible to open the file ") . $file->comments_xml
            );
        }

        foreach ($xml->comment as $comment) {
            if (floatval($comment->id) == $id && Auth::user()->id == floatval($comment->user_id)) {;
                unset($comment[0]);
                break;
            }
        }

        $xml->asXML($path);


        // If something wrong, we return on the form with errors
        $validator->validate();

        return redirect()->route('files.show', [
            'file' => $file,
        ]);
    }

    /**
     * Delete a subcomment
     */
    public function subcomment_destroy(Request $request, int $file_id, int $comment_id, int $id)
    {
        $file = File::find($file_id);;


        // All the validations
        $validator = Validator::make(
            $request->all(),
            []
        );

        // If something wrong, we return on the form with errors
        $validator->validate();

        //The path where all the files are stored
        $path = $file->comments_xml;

        //Try to load the file
        if (!($xml = simplexml_load_file($file->comments_xml))) {
            $validator->errors()->add(
                'comment',
                __("Impossible to open the file ") . $file->comments_xml
            );
        }

        foreach ($xml->comment as $comment) {
            if (floatval($comment->id) == $comment_id) {
                foreach ($comment->subcomment as $subcomment) {
                    if (floatval($subcomment->id) == $id && Auth::user()->id == floatval($subcomment->user_id)) {
                        unset($subcomment[0]);
                        break;
                    }
                }
                break;
            }
        }

        $xml->asXML($path);


        // If something wrong, we return on the form with errors
        $validator->validate();

        return redirect()->route('files.show', [
            'file' => $file,
        ]);
    }
}
