<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BaseController extends Controller
{
    /**
     * Base Controller for Admin Panel
     * Equivalent to App_Controller in CodeIgniter
     */
    
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Upload file (single)
     * Equivalent to MY_Controller->upload_file()
     */
    protected function uploadFile($uploadFolder, $fileName, $fullUrl = true)
    {
        if (request()->hasFile($fileName)) {
            $file = request()->file($fileName);
            $fileExt = $file->getClientOriginalExtension();
            
            // Determine file type
            if ($fileExt == 'pdf') {
                $fileType = 'pdf';
            } elseif (in_array($fileExt, ['mp3', 'aac'])) {
                $fileType = 'audio';
            } else {
                $fileType = 'image';
            }

            // Upload path
            $uploadPath = 'uploads/' . $uploadFolder . '/' . date('mY');
            $fileName = $file->storeAs($uploadPath, $file->hashName(), 'public');

            return [
                'file' => $fullUrl ? asset('storage/' . $fileName) : $fileName,
                'file_type' => $fileType,
                'status' => true
            ];
        }

        return false;
    }

    /**
     * Upload multiple files
     * Equivalent to MY_Controller->upload_file_multiple()
     */
    protected function uploadFileMultiple($uploadFolder, $fileName, $fullUrl = true)
    {
        $files = request()->file($fileName);
        $return = [];

        if ($files) {
            $uploadPath = 'uploads/' . $uploadFolder . '/' . date('m-Y') . '/' . date('W');
            
            foreach ($files as $index => $file) {
                $return[$index] = [
                    'file' => '',
                    'status' => false,
                    'file_type' => ''
                ];

                if ($file && $file->isValid()) {
                    $fileExt = $file->getClientOriginalExtension();
                    $fileType = ($fileExt == 'pdf') ? 'pdf' : 'image';

                    $storedFile = $file->storeAs($uploadPath, $file->hashName(), 'public');

                    $return[$index] = [
                        'file' => $fullUrl ? asset('storage/' . $storedFile) : $storedFile,
                        'status' => true,
                        'file_type' => $fileType
                    ];
                }
            }
        }

        return $return;
    }
}
