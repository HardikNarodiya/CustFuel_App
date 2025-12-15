<?php

namespace App\Helper;

use App\Tools\OtherTrait;

class ImageHelper
{
    use OtherTrait;
    //Image Upload
    public static function ImageUpload($params, $file)
    {
        $currentMonth = date('M');
        $currentYear = date('Y');
        // $CurrentDateTime = date('YmdHis');
        $FinalPath = 'Upload/' . $currentYear . '-' . $currentMonth . '/' . $params['Site_Id'] . '/DSM_Balancing' . '/' . $params['Image_Type'] . '_slip_photo/';
        $uploaddsmDirectory = public_path('relcon-tech');
        $storePath = $uploaddsmDirectory . '/' . $FinalPath;

        if (!file_exists($storePath)) {
            mkdir($storePath, 0777, true);
        }
        $DSM_Date = date("Ymd", strtotime($params['Dsm_Date']));
        // $baseDirectory = $uploaddsmDirectory . '/' . 'DSM_Balancing' . '/' . $params['Site_Id'] . '/' . $params['Dsm_Date'];
        if (isset($file)) {
            $imgextetion = $file->getClientOriginalExtension();
            // $imageData = base64_decode($Card_Slip_File);
            $imageName = $DSM_Date . '_' . $params['Shift_No'] . '_' . $params['Image_Type'] . '_' . uniqid() . '.' . $imgextetion; //uniqid is imp in case of multiple images 

            // Move the uploaded file to the target directory
            $upload = $file->move($storePath, $imageName);
            // $imagePath = $baseDirectory . '/card_slip_photo/' . $imageName;                        
            // $upload = file_put_contents($imagePath, $Card_Slip_File);
            $FoladerPath = $FinalPath . $imageName;
            $DSM_image = $FoladerPath;
            // $DSM_image = $image;
        }
        return $DSM_image;
    }

    public static function InvoiceUpload($Files, $siteId)
    {

        $currentMonth = date('M');
        $currentYear = date('Y');
        $CurrentDateTime = date('YmdHis');
        $FinalPath = 'Upload/' . $currentYear . '-' . $currentMonth . '/' . $siteId . '/Offloading';
        $uploaddsmDirectory = public_path('relcon-tech');

        $storePath = $uploaddsmDirectory . '/' . $FinalPath;
        if (!file_exists($storePath)) {
            mkdir($storePath, 0777, true);
        }

        if (isset($Files)) {

            $imgextetion = $Files->getClientOriginalExtension();
            // $imageData = base64_decode($Card_Slip_File);
            $imageName = $CurrentDateTime . '_' . $siteId . '_' . uniqid() . '.' . $imgextetion; //uniqid is imp in case of multiple images 

            // Move the uploaded file to the target directory
            $upload = $Files->move($storePath, $imageName);
            // $imagePath = $baseDirectory . '/card_slip_photo/' . $imageName;                        
            // $upload = file_put_contents($imagePath, $Card_Slip_File);
            $FoladerPath = $FinalPath . '/' . $imageName;
        }
        return  $FoladerPath;
    }

    //Payment Image Upload
    public static function PaymentImageUpload($params, $file)
    {
        $currentMonth = date('M');
        $currentYear = date('Y');
        $FinalPath = 'Upload/' . $currentYear . '-' . $currentMonth . '/Cust_Payment' . '/';
        $uploaddsmDirectory = public_path('relcon-tech');
        $storePath = $uploaddsmDirectory . '/' . $FinalPath;

        if (!file_exists($storePath)) {
            mkdir($storePath, 0777, true);
        }
        $Date = date("Ymd");
        if (isset($file)) {
            $imgextetion = $file->getClientOriginalExtension();
            // $imageData = base64_decode($Card_Slip_File);
            $imageName = $Date . '_' . $params['Cust_No'] . '_' . $params['Custid'] . '_' . uniqid() . '.' . $imgextetion; //uniqid is imp in case of multiple images 

            // Move the uploaded file to the target directory
            $upload = $file->move($storePath, $imageName);
            $FoladerPath = $FinalPath . $imageName;
            $Payment_image = $FoladerPath;
        }
        return $Payment_image;
    }

    //Registration Image Upload
    public static function UserDocumentUpload($loginId, $filename, $file)
    {
        $baseFolder = 'relcon-tech/registration/photo/' . $loginId . '/';
        $uploadPath = public_path($baseFolder);

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $file->move($uploadPath, $filename);

        return $baseFolder . $filename;
    }
}
