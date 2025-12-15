<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\ORM_Model\AlarmList\Methods\AlarmListInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;

class AlarmEventController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $alarmListRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        AlarmListInterface $alarmListInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->alarmListRepo = $alarmListInterface;
    }

    //for Report
    public function getalarmlist(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                if ($params['Start_Date'] > $params['End_Date']) {
                    return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
                }
                $result = $this->alarmListRepo->FindByDate($params, $isfound);
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
