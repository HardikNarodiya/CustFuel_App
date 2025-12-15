<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\ORM_Model\FirmwareUpdate\FirmwareUpdateInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FirmwareUploadController extends Controller
{
    use OtherTrait;
    private $firmwareUpdateRepo;
    public function __construct(FirmwareUpdateInterface $firmwareUpdateInterface)
    {
        $this->firmwareUpdateRepo = $firmwareUpdateInterface;
    }
    // file name sample format - 

    // BOS_WIRELESS_PHP_AGS_010025_021221_P10.zip
    // WIRELESS_SLAVE_CARD_DU_030161_181121_V6.zip
    // WIRELESS_IO_CARD_TI_030161_181121_V1.zip
    // WIRELESS_TAG_READER_KSRTC_030161_181121_V1.zip

    public function upload(Request $request)
    {
        try {
            $isfound = true;
            $issaved = true;
            $isreturn = false;
            $params = $request->except('_method', '_token');
            $request->validate([
                'file' => 'required|mimes:zip|max:10240'
            ]);
            $uploadedFile = $request->file('file');
            $filename = $uploadedFile->getClientOriginalName();
            $tempfile = explode('_', $filename);
            if (count($tempfile) != 7) {
                return response($this->GenerateResponse(442, [], 'Invalid file.'), 442);
            }
            $file = new Filesystem;
            $filepath = 'public/FirmwareFiles/BOS';     // inside storage folder
            if ($params['firmware_type'] == 1) {    // BOS    
                $filepath = 'public/FirmwareFiles/BOS';
                $file->cleanDirectory(storage_path('app/public/FirmwareFiles/BOS'));                // delete all files from folder
                // validate file name here -
                if ($tempfile[0] == 'BOS') {
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                } else {
                    return response($this->GenerateResponse(442, [], 'Invalid BOS file.'), 442);
                }
            } else if ($params['firmware_type'] == 2) {    // IO Card
                $filepath = 'public/FirmwareFiles/IO_Card';
                $file->cleanDirectory(storage_path('app/public/FirmwareFiles/IO_Card'));            // delete all files from folder

                if ($tempfile[1] == 'IO') {
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                } else {
                    return response($this->GenerateResponse(442, [], 'Invalid Interface Card File.'), 442);
                }
            } else if ($params['firmware_type'] == 3) {    // Wireless Slave
                $filepath = 'public/FirmwareFiles/Wireless_Slave';
                $file->cleanDirectory(storage_path('app/public/FirmwareFiles/Wireless_Slave'));     // delete all files from folder

                if ($tempfile[1] == 'SLAVE') {
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                } else {
                    return response($this->GenerateResponse(442, [], 'Invalid Wireless Slave File.'), 442);
                }
            } else {    // Keypad(4)
                $filepath = 'public/FirmwareFiles/Keypad';
                $file->cleanDirectory(storage_path('app/public/FirmwareFiles/Keypad'));             // delete all files from folder

                if ($tempfile[1] == 'TAG') {
                    $patchversion = $tempfile[4];
                    $patchdate = $tempfile[5];
                } else {
                    return response($this->GenerateResponse(442, [], 'Invalid Keypad File.'), 442);
                }
            }

            $isfileUploaded = Storage::putFileAs(           // upload new file in storage\app\public\FirmwareFiles
                $filepath,
                $uploadedFile,
                $filename
            );
            if ($isfileUploaded) {
                $data = [
                    'Type' => $params['firmware_type'],
                    'Version' => $patchversion,
                    'Date' => $patchdate,
                    'File_Name' => $filename,
                    'Upload_Date' => date('Y-m-d H:i:s')
                ];

                $findby = [
                    'Type' => $params['firmware_type']
                ];
                $firmwaredata = $this->firmwareUpdateRepo->FindFirstByArgument($findby, $isfound);
                if (!$isfound) {
                    return response($this->GenerateResponse(500, [], 'Something went wrong. Try again.'), 500);
                } elseif (count($firmwaredata) > 0 && $isfound) {
                    // update
                    $update = $this->firmwareUpdateRepo->Update($firmwaredata['id'], $data, $issaved, $isreturn);
                    if (!$issaved) {
                        $message = "Model Exception : " . __METHOD__ . " exception for Firmware Update id : " . $firmwaredata['id'] . " Firmware detail update failed";
                        return response($this->GenerateResponse(501, [],  $message), 501);
                    }
                } else {
                    // save
                    $save = $this->firmwareUpdateRepo->Save($data, $issaved, $isreturn);
                    if ($save === null && !$issaved || !$issaved) {
                        $message = "Model Exception : " . __METHOD__ . " exception saving firmware upload data";
                        return response($this->GenerateResponse(501, [],  $message), 501);
                    }
                }
                return response($this->GenerateResponse(200, [], 'File uploaded successfully.'), 200);
            } else {
                return response($this->GenerateResponse(500, [], 'Something went wrong. Try again.'), 500);
            }

            //  $fileUpload = new FileUpload;   //  model
            //  if($request->file()) {
            //      $file_name = time().'_'.$request->file->getClientOriginalName();
            //      $file_path = $request->file('file')->storeAs('uploads', $file_name, 'public');     
            //      $fileUpload->name = time().'_'.$request->file->getClientOriginalName();
            //      $fileUpload->path = '/storage/' . $file_path;
            //      $fileUpload->save();
            //      return response()->json(['success'=>'File uploaded successfully.']);
            //  }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
