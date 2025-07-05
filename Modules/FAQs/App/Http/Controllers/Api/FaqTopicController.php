<?php

namespace Modules\FAQs\App\Http\Controllers\Api;

use Exception;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Types\CacheKeysType;
use Illuminate\Support\Facades\Auth;
use Modules\FAQs\App\Repositories\FaqTopicRepository;
use Modules\FAQs\App\Transformers\Api\FaqTopic\FaqTopicResource;

class FaqTopicController extends Controller
{
    use ApiResponseTrait;


    protected $topicRepository;

    protected $_config;
    protected $guard;

    public function __construct(FaqTopicRepository $topicRepository)
    {


        $this->guard = 'user-api';

        Auth::setDefaultDriver($this->guard);
        $this->_config = request('_config');
        $this->topicRepository = $topicRepository;
        // permissions
        // $this->middleware('auth:' . $this->guard);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $currentLocale=core()->getCurrentLocale();
            $data = app( CacheKeysType::getFaqTopicsCacheKeys()[$currentLocale] );
            if (!$data) {
                return $this->messageResponse(
                    __("app.data_not_found'"),
                    false,
                    404
                );
            }
            return $this->successResponse(FaqTopicResource::collection($data));
        } catch (Exception $e) {
            dd($e->getMessage());
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }




    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try {
            $data = $this->topicRepository->find($id);
            return $this->successResponse(new FaqTopicResource($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }



}
