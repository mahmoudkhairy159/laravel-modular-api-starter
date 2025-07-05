<?php

namespace Modules\Core\App\Http\Controllers\Api;

use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Auth;
use Modules\Core\App\Repositories\CoreConfigRepository;

class CoreConfigController extends Controller
{

    use ApiResponseTrait;


    protected $coreConfigRepository;

    protected $_config;
    protected $guard;

    public function __construct(CoreConfigRepository $coreConfigRepository)
    {
        $this->guard = 'user-api';

        Auth::setDefaultDriver($this->guard);
        $this->_config = request('_config');
        $this->coreConfigRepository = $coreConfigRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $data = $this->coreConfigRepository->getAllConfigs();
            return $this->successResponse($data);
        } catch (Exception $e) {
            return $this->errorResponse(
                [$e->getMessage(), $e->getCode()],
                __('app.something-went-wrong'),
                500
            );
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function web()
    {
        try {
            $data = $this->coreConfigRepository->getWebConfigs();
            return $this->successResponse($data);
        } catch (Exception $e) {
            return $this->errorResponse(
                [$e->getMessage(), $e->getCode()],
                __('app.something-went-wrong'),
                500
            );
        }
    }

      /**
     * Display a listing of the resource.
     */
    public function terms()
    {
        try {
            $data = $this->coreConfigRepository->getTermsConfigs();
            return $this->successResponse($data);
        } catch (Exception $e) {
            return $this->errorResponse(
                [$e->getMessage(), $e->getCode()],
                __('app.something-went-wrong'),
                500
            );
        }
    }
    public function mobile()
    {
        try {
            $data = $this->coreConfigRepository->getMobileConfigs();
            return $this->successResponse($data);
        } catch (Exception $e) {
            return $this->errorResponse(
                [$e->getMessage(), $e->getCode()],
                __('app.something-went-wrong'),
                500
            );
        }
    }
}
