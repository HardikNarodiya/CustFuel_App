<?php

namespace App\Http\Controllers;

use App\Usables_Extensions\WriteRead;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="KSRTC API Demo Documentation",
 *      description="API Documentation for KSRTC HPCL",
 *      @OA\Contact(
 *          email="info@relconsystems.com"
 *      ),
 *      @OA\License(
 *          name="Apache 2.0",
 *          url="http://www.apache.org/licenses/LICENSE-2.0.html"
 *      )
 * ),
 *   @OA\Server(
 *        url="http://127.0.0.1:8000",
 *        description="Demo API Server"
 *   ),
 */

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests, WriteRead;
}
