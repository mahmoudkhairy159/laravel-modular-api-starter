<?php

namespace Modules\FAQs\App\Http\Controllers\Api;

use Exception;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\FAQs\App\Repositories\FaqRepository;
use Modules\FAQs\App\Transformers\Api\Faq\FaqResource;

class FaqController extends Controller
{
    use ApiResponseTrait;


    protected $faqRepository;

    protected $_config;
    protected $guard;

    public function __construct(FaqRepository $faqRepository)
    {
        $this->guard = 'user-api';

        Auth::setDefaultDriver($this->guard);
        $this->_config = request('_config');
        $this->faqRepository = $faqRepository;
        // permissions
        // $this->middleware('auth:' . $this->guard);
    }


    public function getByTopicId($topic_id)
    {
        try {
            //$data = $this->faqRepository->getCachedActiveFaqsByTopicId($topic_id);
            $data = $this->faqRepository->getActiveFaqsByTopicId($topic_id);

            return $this->successResponse(FaqResource::collection($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                $e->getMessage(),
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
            $data = $this->faqRepository->findOrFail($id);
            return $this->successResponse(new FaqResource($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }
}
