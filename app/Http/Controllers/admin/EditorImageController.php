<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EditorImageController extends Controller
{
    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {

            $file = $request->file('upload');

            $fileName = time().'_'.$file->getClientOriginalName();

            $destinationPath = public_path(
                'frontend/warnmat/products'
            );

            // Create folder if not exists
            if (!file_exists($destinationPath)) {

                mkdir($destinationPath, 0777, true);
            }

            // Upload file
            $file->move($destinationPath, $fileName);

            // Generate URL
            $url = asset(
                'frontend/warnmat/products/'.$fileName
            );

            // RETURN JAVASCRIPT RESPONSE
            return response("
                <script>
                    window.parent.CKEDITOR.tools.callFunction(
                        ".$request->CKEditorFuncNum.",
                        '".$url."',
                        'Image uploaded successfully'
                    );
                </script>
            ");
        }
    }
}